<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        ini_set('memory_limit', '-1');
        DB::disableQueryLog();

        // ================================================================
        // SILAKAN UBAH JUMLAH DATA DUMMY PRODUK DI SINI:
        // ================================================================
        $total = 15000; // Tinggal ubah angka ini sesuka Anda
        // ================================================================

        // Pastikan kategori sudah ada
        if (Kategori::count() === 0) {
            $this->call(KategoriSeeder::class);
        }

        $kategoriIds = Kategori::pluck('id_kategori')->all();
        if (empty($kategoriIds)) {
            $this->command->error('Tabel kategori masih kosong!');

            return;
        }

        $faker = Faker::create('id_ID');

        // Daftar produk realistis bawaan
        $produkDasar = [
            'Sabun Mandi Cair Lifebuoy Total 10 Refill 450ml',
            'Sabun Cuci Piring Sunlight Jeruk Nipis 750ml',
            'Deterjen Bubuk Rinso Molto Rose Fresh 770g',
            'Pembersih Lantai Wipol Karbol Cemara 780ml',
            'Pasta Gigi Pepsodent Pencegah Gigi Berlubang 190g',
            'Shampoo Pantene Anti Ketombe & Rontok 290ml',
            'Minyak Goreng Sania Pouch 2 Liter',
            'Beras Ramos Super Premium 5 Kg',
            'Indomie Mi Goreng Spesial 1 Dus (40 Pcs)',
            'Indomie Kuah Rasa Ayam Bawang 1 Dus (40 Pcs)',
            'Susu UHT Ultra Milk Cokelat 1000ml',
            'Kopi Kapal Api Spesial Mix 1 Renceng (10 Sachet)',
            'Biskuit Roma Kelapa Renyah 300g',
            'Gula Pasir Kristal Gulaku Tebu Murni 1 Kg',
            'Kaos Polos Basic Cotton Combed 30s Hitam (Size L)',
            'Kaos Polos Basic Cotton Combed 30s Putih (Size M)',
            'Kemeja Flannel Pria Lengan Panjang Kotak-Kotak',
            'Celana Chino Slim Fit Pria Abu-Abu (Size 32)',
            'Jaket Hoodie Polos Zipper Fleece Katun Unisex',
            'Daster Santai Rayon Motif Bunga Nyaman',
        ];

        // Masukkan produk dasar terlebih dahulu jika belum ada
        foreach ($produkDasar as $nama) {
            if (! Produk::where('nama_produk', $nama)->exists()) {
                $beli = rand(10, 100) * 1000;
                Produk::create([
                    'id_kategori' => $kategoriIds[array_rand($kategoriIds)],
                    'nama_produk' => $nama,
                    'harga_beli' => $beli,
                    'harga_jual' => $beli + rand(3, 30) * 1000,
                    'stok' => rand(20, 150),
                    'stok_minimum' => rand(5, 15),
                    'deskripsi' => 'Produk kebutuhan belanja harian berkualitas.',
                ]);
            }
        }

        $currentCount = Produk::count();
        $remaining = max(0, $total - $currentCount);

        if ($remaining > 0) {
            $this->command->info("Menambahkan {$remaining} data Produk baru untuk mencapai target {$total}...");
            $bar = $this->command->getOutput()->createProgressBar($remaining);
            $bar->start();

            $chunkSize = 2500;
            $namaPrefixes = [
                'Sabun Mandi', 'Deterjen Cair', 'Biskuit Cokelat', 'Minyak Goreng',
                'Beras Pulen', 'Kaos Polos', 'Kabel Charger', 'Botol Minum',
                'Tisu Wajah', 'Sikat Gigi', 'Keripik Kentang', 'Pembersih Kaca',
                'Kopi Bubuk', 'Susu Steril', 'Snack Rumput Laut', 'Roti Gandum',
            ];

            while ($remaining > 0) {
                $currentChunk = min($chunkSize, $remaining);
                $batch = [];

                for ($i = 0; $i < $currentChunk; $i++) {
                    $beli = rand(5, 200) * 1000;
                    $prefix = $namaPrefixes[array_rand($namaPrefixes)];

                    $batch[] = [
                        'id_kategori' => $kategoriIds[array_rand($kategoriIds)],
                        'nama_produk' => $prefix.' '.$faker->words(2, true).' '.rand(100, 9999),
                        'harga_beli' => $beli,
                        'harga_jual' => $beli + rand(3, 40) * 1000,
                        'stok' => rand(10, 200),
                        'stok_minimum' => rand(5, 20),
                        'deskripsi' => $faker->sentence(),
                    ];
                }

                DB::table('produk')->insert($batch);
                unset($batch);

                $bar->advance($currentChunk);
                $remaining -= $currentChunk;
            }

            $bar->finish();
            $this->command->newLine();
        }

        $this->command->info('Sukses! Total data produk sekarang: '.Produk::count());
    }
}
