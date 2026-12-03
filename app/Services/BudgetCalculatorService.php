<?php

namespace App\Services;

use App\Models\Destination;
use App\Models\ItineraryItem;
use App\Models\Trip;
use App\Models\TripCost;

class BudgetCalculatorService
{
    /**
     * Calculate subtotal for a cost line.
     * Returns null when unit price is unknown ("belum dihitung"), never treating it as 0 / free.
     */
    public function calculateSubtotal(?float $hargaSatuan, int $jumlah): ?float
    {
        if ($hargaSatuan === null) {
            return null;
        }

        return round($hargaSatuan * max(1, $jumlah), 2);
    }

    /**
     * Resolve default quantity based on calculation basis and trip parameters.
     */
    public function resolveDefaultQuantity(string $dasarPerhitungan, Trip $trip, ?int $requestedQuantity = null): int
    {
        if ($requestedQuantity !== null && $requestedQuantity > 0) {
            return $requestedQuantity;
        }

        return match ($dasarPerhitungan) {
            'per_orang' => max(1, (int) $trip->jumlah_peserta),
            'per_hari' => max(1, (int) $trip->durasi_hari),
            default => 1,
        };
    }

    /**
     * Create or update the TripCost row associated with an ItineraryItem.
     */
    public function syncItemCost(Trip $trip, ItineraryItem $item, Destination $destination): TripCost
    {
        $dasar = $destination->jenis_harga === 'per_kelompok' ? 'per_kelompok' : 'per_orang';
        $jumlah = $dasar === 'per_orang' ? max(1, (int) $trip->jumlah_peserta) : 1;
        $hargaSatuan = $destination->estimasi_harga !== null ? (float) $destination->estimasi_harga : null;
        $subtotal = $this->calculateSubtotal($hargaSatuan, $jumlah);

        $categoryName = strtolower($destination->category?->nama_kategori ?? '');
        if (str_contains($categoryName, 'penginapan') || str_contains($categoryName, 'hotel')) {
            $jenisBiaya = 'penginapan';
            $prefix = 'Penginapan ';
        } elseif (str_contains($categoryName, 'kuliner')) {
            $jenisBiaya = 'kuliner';
            $prefix = 'Kuliner ';
        } else {
            $jenisBiaya = 'tiket';
            $prefix = 'Tiket ';
        }

        return TripCost::updateOrCreate(
            [
                'id_trip' => $trip->id_trip,
                'id_item' => $item->id_item,
            ],
            [
                'nama_biaya' => $prefix . $destination->nama,
                'jenis_biaya' => $jenisBiaya,
                'dasar_perhitungan' => $dasar,
                'jumlah' => $jumlah,
                'subtotal' => $subtotal,
            ]
        );
    }

    /**
     * Recalculate itinerary item costs when trip participants or duration change,
     * then refresh trip.total_estimasi.
     */
    public function syncCostsWithTripParameters(Trip $trip): Trip
    {
        $costs = $trip->costs()->with('itineraryItem.destination')->get();

        foreach ($costs as $cost) {
            $newJumlah = match ($cost->dasar_perhitungan) {
                'per_orang' => max(1, (int) $trip->jumlah_peserta),
                'per_hari' => max(1, (int) $trip->durasi_hari),
                default => max(1, (int) $cost->jumlah),
            };

            if ($cost->itineraryItem && $cost->itineraryItem->destination) {
                $hargaSatuan = $cost->itineraryItem->destination->estimasi_harga !== null
                    ? (float) $cost->itineraryItem->destination->estimasi_harga
                    : null;

                $cost->update([
                    'jumlah' => $newJumlah,
                    'subtotal' => $this->calculateSubtotal($hargaSatuan, $newJumlah),
                ]);
            } elseif ($cost->jumlah > 0 && $cost->subtotal !== null && $newJumlah !== (int) $cost->jumlah) {
                $unit = (float) $cost->subtotal / max(1, (int) $cost->jumlah);
                $cost->update([
                    'jumlah' => $newJumlah,
                    'subtotal' => $this->calculateSubtotal($unit, $newJumlah),
                ]);
            }
        }

        return $this->recalculateTrip($trip);
    }

    /**
     * Sum all known (non-null) subtotals and update trip.total_estimasi.
     */
    public function recalculateTrip(Trip $trip): Trip
    {
        $total = (float) $trip->costs()
            ->whereNotNull('subtotal')
            ->sum('subtotal');

        $trip->update([
            'total_estimasi' => round($total, 2),
        ]);

        return $trip->fresh();
    }

    /**
     * Build budget summary metrics including unknown ("belum dihitung") component count.
     */
    public function summarize(Trip $trip): array
    {
        $costs = $trip->relationLoaded('costs') ? $trip->costs : $trip->costs()->get();
        $totalEstimasi = round((float) $costs->whereNotNull('subtotal')->sum('subtotal'), 2);
        $anggaran = round((float) $trip->anggaran, 2);
        $sisaAnggaran = round($anggaran - $totalEstimasi, 2);
        $belumDihitungCount = $costs->whereNull('subtotal')->count();

        return [
            'anggaran' => $anggaran,
            'total_estimasi' => $totalEstimasi,
            'sisa_anggaran' => $sisaAnggaran,
            'is_over_budget' => $sisaAnggaran < 0,
            'belum_dihitung_count' => $belumDihitungCount,
        ];
    }
}
