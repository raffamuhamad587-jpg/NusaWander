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
                'trip_id' => $trip->id,
                'itinerary_item_id' => $item->id,
            ],
            [
                'nama_biaya' => $prefix . $destination->nama,
                'jenis_biaya' => $jenisBiaya,
                'dasar_perhitungan' => $dasar,
                'jumlah' => $jumlah,
                'harga_satuan' => $hargaSatuan,
                'subtotal' => $subtotal,
            ]
        );
    }

    /**
     * Recalculate per-person / per-day costs when trip participants or duration change,
     * then refresh trip.total_estimasi.
     */
    public function syncCostsWithTripParameters(Trip $trip): Trip
    {
        $costs = $trip->costs()->get();

        foreach ($costs as $cost) {
            $newJumlah = match ($cost->dasar_perhitungan) {
                'per_orang' => max(1, (int) $trip->jumlah_peserta),
                'per_hari' => max(1, (int) $trip->durasi_hari),
                default => max(1, (int) $cost->jumlah),
            };

            $hargaSatuan = $cost->harga_satuan !== null ? (float) $cost->harga_satuan : null;

            $cost->update([
                'jumlah' => $newJumlah,
                'subtotal' => $this->calculateSubtotal($hargaSatuan, $newJumlah),
            ]);
        }

        return $this->recalculateTrip($trip);
    }

    /**
     * Sum only realized/known (non-null) subtotals and update trip.total_estimasi.
     * Manual costs (itinerary_item_id IS NULL) count immediately; itinerary item costs
     * only deduct from the budget after the tourist checks them as visited (is_visited = true).
     */
    public function recalculateTrip(Trip $trip): Trip
    {
        $total = (float) $trip->costs()
            ->whereNotNull('subtotal')
            ->where(function ($query) {
                $query->whereNull('itinerary_item_id')
                    ->orWhereHas('itineraryItem', function ($itemQuery) {
                        $itemQuery->where('is_visited', true);
                    });
            })
            ->sum('subtotal');

        $trip->update([
            'total_estimasi' => round($total, 2),
        ]);

        return $trip->fresh();
    }

    /**
     * Build budget summary metrics separating realized spending (visited items + manual costs)
     * from full planned estimate, plus unknown ("belum dihitung") count and visit progress.
     */
    public function summarize(Trip $trip): array
    {
        $costs = $trip->relationLoaded('costs')
            ? $trip->costs
            : $trip->costs()->with('itineraryItem')->get();

        $items = $trip->relationLoaded('itineraryItems')
            ? $trip->itineraryItems
            : $trip->itineraryItems()->get();

        $totalRencana = round((float) $costs->whereNotNull('subtotal')->sum('subtotal'), 2);
        $totalTerpakai = round((float) $costs
            ->filter(function (TripCost $cost) {
                if ($cost->subtotal === null) {
                    return false;
                }

                if ($cost->itinerary_item_id === null) {
                    return true;
                }

                return (bool) $cost->itineraryItem?->is_visited;
            })
            ->sum('subtotal'), 2);

        $anggaran = round((float) $trip->anggaran, 2);
        $sisaAnggaran = round($anggaran - $totalTerpakai, 2);
        $belumDihitungCount = $costs->whereNull('subtotal')->count();

        return [
            'anggaran' => $anggaran,
            'total_estimasi' => $totalTerpakai,
            'total_terpakai' => $totalTerpakai,
            'total_rencana' => $totalRencana,
            'sisa_anggaran' => $sisaAnggaran,
            'is_over_budget' => $sisaAnggaran < 0,
            'is_plan_over_budget' => ($anggaran - $totalRencana) < 0,
            'belum_dihitung_count' => $belumDihitungCount,
            'visited_count' => $items->where('is_visited', true)->count(),
            'total_items_count' => $items->count(),
        ];
    }
}
