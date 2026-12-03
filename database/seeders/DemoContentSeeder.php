<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\ItineraryItem;
use App\Models\Trip;
use App\Models\TripCost;
use App\Models\User;
use App\Services\BudgetCalculatorService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $wisatawan = User::updateOrCreate(
            ['email' => 'ravi@nusawander.test'],
            [
                'nama' => 'Ravi Patel',
                'password_hash' => Hash::make((string) env('DEMO_USER_PASSWORD', 'password')),
            ]
        );

        $wisatawan->role = 'wisatawan';
        $wisatawan->email_verified_at = $wisatawan->email_verified_at ?? now();
        $wisatawan->save();

        $tamanSari = Destination::where('nama', 'Taman Sari Yogyakarta')->first();
        $gudeg = Destination::where('nama', 'Gudeg Yu Djum Wijilan')->first();
        $heha = Destination::where('nama', 'HeHa Sky View')->first();

        if (! $tamanSari || ! $gudeg || ! $heha) {
            return;
        }

        if (Trip::where('id_user', $wisatawan->id_user)->exists()) {
            return;
        }

        $trip = Trip::create([
            'id_user' => $wisatawan->id_user,
            'nama_trip' => 'Jelajah Yogyakarta 2 Hari',
            'wilayah_tujuan' => 'Yogyakarta',
            'tanggal_mulai' => now()->addDays(7)->toDateString(),
            'durasi_hari' => 2,
            'jumlah_peserta' => 2,
            'anggaran' => 800000.00,
            'preferensi' => [
                'kategori_ids' => array_values(array_unique([$tamanSari->id_kategori, $gudeg->id_kategori, $heha->id_kategori])),
                'prioritas_biaya' => 'seimbang',
            ],
            'total_estimasi' => 450000.00,
        ]);

        $item1 = ItineraryItem::create([
            'id_trip' => $trip->id_trip,
            'id_destinasi' => $tamanSari->id_destinasi,
            'hari_ke' => 1,
            'urutan_kunjungan' => 1,
            'catatan' => 'Berangkat pagi agar tidak terlalu panas.',
        ]);

        $item2 = ItineraryItem::create([
            'id_trip' => $trip->id_trip,
            'id_destinasi' => $gudeg->id_destinasi,
            'hari_ke' => 1,
            'urutan_kunjungan' => 2,
            'catatan' => 'Makan siang kuliner khas Yogyakarta.',
        ]);

        $item3 = ItineraryItem::create([
            'id_trip' => $trip->id_trip,
            'id_destinasi' => $heha->id_destinasi,
            'hari_ke' => 2,
            'urutan_kunjungan' => 1,
            'catatan' => 'Datang sore untuk menikmati sunset.',
        ]);

        TripCost::create([
            'id_trip' => $trip->id_trip,
            'id_item' => $item1->id_item,
            'nama_biaya' => 'Tiket ' . $tamanSari->nama,
            'jenis_biaya' => 'tiket',
            'dasar_perhitungan' => 'per_orang',
            'jumlah' => 2,
            'subtotal' => 30000.00,
        ]);

        TripCost::create([
            'id_trip' => $trip->id_trip,
            'id_item' => $item2->id_item,
            'nama_biaya' => 'Kuliner ' . $gudeg->nama,
            'jenis_biaya' => 'kuliner',
            'dasar_perhitungan' => 'per_orang',
            'jumlah' => 2,
            'subtotal' => 70000.00,
        ]);

        TripCost::create([
            'id_trip' => $trip->id_trip,
            'id_item' => $item3->id_item,
            'nama_biaya' => 'Tiket ' . $heha->nama,
            'jenis_biaya' => 'tiket',
            'dasar_perhitungan' => 'per_orang',
            'jumlah' => 2,
            'subtotal' => 50000.00,
        ]);

        TripCost::create([
            'id_trip' => $trip->id_trip,
            'id_item' => null,
            'nama_biaya' => 'Transportasi Lokal (2 Hari)',
            'jenis_biaya' => 'transportasi',
            'dasar_perhitungan' => 'per_hari',
            'jumlah' => 2,
            'subtotal' => 300000.00,
        ]);

        app(BudgetCalculatorService::class)->recalculateTrip($trip);
    }
}
