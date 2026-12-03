<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\DestinationImage;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $alam = Category::where('nama_kategori', 'Alam')->first();
        $budaya = Category::where('nama_kategori', 'Budaya')->first();
        $sejarah = Category::where('nama_kategori', 'Sejarah')->first();
        $kuliner = Category::where('nama_kategori', 'Kuliner')->first();
        $rekreasi = Category::where('nama_kategori', 'Rekreasi')->first();
        $penginapan = Category::where('nama_kategori', 'Penginapan')->first();

        $destinations = [
            [
                'id_kategori' => $sejarah?->id_kategori,
                'nama' => 'Candi Borobudur',
                'deskripsi' => 'Candi Buddha terbesar di dunia yang dibangun pada abad ke-8. Terkenal dengan arsitektur megah dan relief bersejarah.',
                'alamat' => 'Jl. Badrawati, Kw. Candi Borobudur, Kec. Borobudur, Kabupaten Magelang, Jawa Tengah',
                'kota' => 'Magelang',
                'latitude' => -7.60787380,
                'longitude' => 110.20375130,
                'jam_operasional' => '06:30 - 16:30 WIB',
                'estimasi_harga' => 50000.00,
                'jenis_harga' => 'per_orang',
                'status' => 'aktif',
                'image_url' => 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=1000&q=80',
                'image_caption' => 'Panorama stupa Candi Borobudur saat pagi hari',
            ],
            [
                'id_kategori' => $sejarah?->id_kategori,
                'nama' => 'Taman Sari Yogyakarta',
                'deskripsi' => 'Bekas taman dan pemandian kerajaan Keraton Yogyakarta dengan arsitektur kuno dan lorong bawah tanah Sumur Gumuling.',
                'alamat' => 'Patehan, Kecamatan Kraton, Kota Yogyakarta, DI Yogyakarta',
                'kota' => 'Yogyakarta',
                'latitude' => -7.81006700,
                'longitude' => 110.35931500,
                'jam_operasional' => '09:00 - 15:00 WIB',
                'estimasi_harga' => 15000.00,
                'jenis_harga' => 'per_orang',
                'status' => 'aktif',
                'image_url' => 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=1000&q=80',
                'image_caption' => 'Kompleks arsitektur bersejarah Yogyakarta',
            ],
            [
                'id_kategori' => $budaya?->id_kategori,
                'nama' => 'Keraton Ngayogyakarta Hadiningrat',
                'deskripsi' => 'Istana resmi Kesultanan Ngayogyakarta yang menyimpan koleksi pusaka, gamelan, dan pertunjukan seni tradisional.',
                'alamat' => 'Jl. Rotowijayan Blok No. 1, Panembahan, Kraton, Kota Yogyakarta',
                'kota' => 'Yogyakarta',
                'latitude' => -7.80528400,
                'longitude' => 110.36420300,
                'jam_operasional' => '08:30 - 14:30 WIB',
                'estimasi_harga' => 15000.00,
                'jenis_harga' => 'per_orang',
                'status' => 'aktif',
                'image_url' => 'https://images.unsplash.com/photo-1555400038-63f5ba517a47?auto=format&fit=crop&w=1000&q=80',
                'image_caption' => 'Arsitektur klasik dan warisan budaya Nusantara',
            ],
            [
                'id_kategori' => $kuliner?->id_kategori,
                'nama' => 'Gudeg Yu Djum Wijilan',
                'deskripsi' => 'Sentra kuliner gudeg legendaris Yogyakarta dengan resep tradisional manis gurih yang otentik.',
                'alamat' => 'Jl. Wijilan No.167, Panembahan, Kec. Kraton, Kota Yogyakarta',
                'kota' => 'Yogyakarta',
                'latitude' => -7.80491000,
                'longitude' => 110.36442000,
                'jam_operasional' => '06:00 - 22:00 WIB',
                'estimasi_harga' => 35000.00,
                'jenis_harga' => 'per_orang',
                'status' => 'aktif',
                'image_url' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=1000&q=80',
                'image_caption' => 'Hidangan kuliner nasi tradisional khas Yogyakarta',
            ],
            [
                'id_kategori' => $rekreasi?->id_kategori,
                'nama' => 'HeHa Sky View',
                'deskripsi' => 'Spot panorama perbukitan dengan instalasi foto modern, pemandangan lampu kota Yogyakarta, dan area bersantai.',
                'alamat' => 'Jl. Dlingo-Patuk No.2, Patuk, Gunungkidul, DI Yogyakarta',
                'kota' => 'Yogyakarta',
                'latitude' => -7.84950100,
                'longitude' => 110.47835500,
                'jam_operasional' => '10:00 - 21:00 WIB',
                'estimasi_harga' => 25000.00,
                'jenis_harga' => 'per_orang',
                'status' => 'aktif',
                'image_url' => 'https://images.unsplash.com/photo-1519671482749-fd09be7ccebf?auto=format&fit=crop&w=1000&q=80',
                'image_caption' => 'Suasana sore dan panorama lampu kota dari perbukitan',
            ],
            [
                'id_kategori' => $alam?->id_kategori,
                'nama' => 'Pantai Parangtritis',
                'deskripsi' => 'Pantai ikonik di selatan Yogyakarta dengan hamparan pasir vulkanik, gumuk pasir, dan pemandangan matahari terbenam.',
                'alamat' => 'Parangtritis, Kec. Kretek, Kabupaten Bantul, DI Yogyakarta',
                'kota' => 'Yogyakarta',
                'latitude' => -8.02521000,
                'longitude' => 110.33384000,
                'jam_operasional' => '24 Jam',
                'estimasi_harga' => 15000.00,
                'jenis_harga' => 'per_orang',
                'status' => 'aktif',
                'image_url' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1000&q=80',
                'image_caption' => 'Garis pantai selatan dan ombak senja Parangtritis',
            ],
            [
                'id_kategori' => $alam?->id_kategori,
                'nama' => 'Pantai Kuta',
                'deskripsi' => 'Pantai pasir putih ikonik di Bali yang menawarkan pemandangan matahari terbenam memukau dan ombak favorit peselancar.',
                'alamat' => 'Kuta, Kabupaten Badung, Bali',
                'kota' => 'Badung',
                'latitude' => -8.71852440,
                'longitude' => 115.16858160,
                'jam_operasional' => '24 Jam',
                'estimasi_harga' => 10000.00,
                'jenis_harga' => 'per_kelompok',
                'status' => 'aktif',
                'image_url' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1000&q=80',
                'image_caption' => 'Pemandangan pesisir tropis Bali di area Kuta',
            ],
            [
                'id_kategori' => $budaya?->id_kategori,
                'nama' => 'Desa Adat Penglipuran',
                'deskripsi' => 'Desa tradisional Bali yang terkenal dengan tata ruang rapi, kebersihan lingkungan, dan kelestarian arsitektur adat.',
                'alamat' => 'Jl. Penglipuran, Kubu, Kec. Bangli, Kabupaten Bangli, Bali',
                'kota' => 'Bangli',
                'latitude' => -8.42228400,
                'longitude' => 115.35969900,
                'jam_operasional' => '08:15 - 18:30 WITA',
                'estimasi_harga' => null, // Contoh komponen harga belum diisi Admin ("belum dihitung")
                'jenis_harga' => 'per_orang',
                'status' => 'aktif',
                'image_url' => 'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=1000&q=80',
                'image_caption' => 'Suasana desa adat dan arsitektur tradisional Bali',
            ],
            [
                'id_kategori' => $penginapan?->id_kategori,
                'nama' => 'Homestay Prawirotaman Jogja',
                'deskripsi' => 'Penginapan nyaman bergaya tropis di kawasan Prawirotaman, dekat pusat kuliner dan akses mudah ke Keraton Yogyakarta.',
                'alamat' => 'Jl. Prawirotaman No. 28, Brontokusuman, Mergangsan, Kota Yogyakarta',
                'kota' => 'Yogyakarta',
                'latitude' => -7.81865000,
                'longitude' => 110.37095000,
                'jam_operasional' => 'Check-in 14:00 / Check-out 12:00 WIB',
                'estimasi_harga' => 275000.00,
                'jenis_harga' => 'per_kelompok',
                'status' => 'aktif',
                'image_url' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1000&q=80',
                'image_caption' => 'Area kolam dan penginapan tropis Prawirotaman',
            ],
            [
                'id_kategori' => $kuliner?->id_kategori,
                'nama' => 'Sate Klathak Pak Pong',
                'deskripsi' => 'Kuliner sate kambing khas Bantul yang dibakar menggunakan jeruji besi dengan kuah gulai gurih.',
                'alamat' => 'Jl. Sultan Agung No. 18, Jejeran, Wonokromo, Pleret, Bantul, DI Yogyakarta',
                'kota' => 'Yogyakarta',
                'latitude' => -7.87122000,
                'longitude' => 110.38873000,
                'jam_operasional' => '09:00 - 23:00 WIB',
                'estimasi_harga' => 45000.00,
                'jenis_harga' => 'per_orang',
                'status' => 'aktif',
                'image_url' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=1000&q=80',
                'image_caption' => 'Sajian sate panggang khas kuliner Bantul',
            ],
            [
                'id_kategori' => $penginapan?->id_kategori,
                'nama' => 'Kuta Heritage Beach Inn',
                'deskripsi' => 'Hotel butik ramah anggaran di area Kuta dengan kolam renang dan jarak jalan kaki ke Pantai Kuta.',
                'alamat' => 'Jl. Poppies Lane II, Kuta, Kabupaten Badung, Bali',
                'kota' => 'Badung',
                'latitude' => -8.71654000,
                'longitude' => 115.17185000,
                'jam_operasional' => 'Check-in 14:00 / Check-out 12:00 WITA',
                'estimasi_harga' => 350000.00,
                'jenis_harga' => 'per_kelompok',
                'status' => 'aktif',
                'image_url' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1000&q=80',
                'image_caption' => 'Kamar penginapan butik tropis dekat Pantai Kuta',
            ],
            [
                'id_kategori' => $kuliner?->id_kategori,
                'nama' => 'Warung Nasi Ayam Kedewatan',
                'deskripsi' => 'Hidangan nasi campur Bali autentik berisi ayam betutu suwir, sate lilit, lawar, dan sambal matah segar.',
                'alamat' => 'Jl. Kayu Jati No. 12, Seminyak, Kabupaten Badung, Bali',
                'kota' => 'Badung',
                'latitude' => -8.68193000,
                'longitude' => 115.15831000,
                'jam_operasional' => '08:00 - 21:00 WITA',
                'estimasi_harga' => 40000.00,
                'jenis_harga' => 'per_orang',
                'status' => 'aktif',
                'image_url' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1000&q=80',
                'image_caption' => 'Sajian nasi campur dan lauk khas Bali',
            ],
        ];

        foreach ($destinations as $destData) {
            if (! $destData['id_kategori']) {
                continue;
            }

            $imageUrl = $destData['image_url'] ?? null;
            $imageCaption = $destData['image_caption'] ?? $destData['nama'];
            unset($destData['image_url'], $destData['image_caption']);

            $destination = Destination::updateOrCreate(
                ['nama' => $destData['nama']],
                $destData
            );

            if ($imageUrl) {
                DestinationImage::updateOrCreate(
                    [
                        'id_destinasi' => $destination->id_destinasi,
                        'urutan_tampil' => 1,
                    ],
                    [
                        'url_gambar' => $imageUrl,
                        'keterangan' => $imageCaption,
                    ]
                );
            }
        }
    }
}
