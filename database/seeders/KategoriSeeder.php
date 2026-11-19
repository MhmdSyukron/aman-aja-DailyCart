<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        // ================================================================
        // SILAKAN UBAH JUMLAH DATA DUMMY KATEGORI DI SINI:
        // ================================================================
        $total = 20; // Tinggal ubah angka ini sesuka Anda
        // ================================================================

        $kategoriDasar = [
            ['nama_kategori' => 'Kebutuhan Rumah & Kebersihan', 'deskripsi' => 'Sabun mandi, deterjen pakaian, dan pembersih lantai'],
            ['nama_kategori' => 'Makanan & Minuman (F&B)', 'deskripsi' => 'Snack, biskuit, mie instan, susu, dan minuman kemasan'],
            ['nama_kategori' => 'Pakaian & Fashion', 'deskripsi' => 'Kaos santai, kemeja, celana, dan pakaian harian'],
            ['nama_kategori' => 'Elektronik & Gadget', 'deskripsi' => 'Kipas angin, blender, kabel charger, dan powerbank'],
            ['nama_kategori' => 'Kesehatan & Perawatan Tubuh', 'deskripsi' => 'Skincare, pasta gigi, sampo, dan vitamin'],
            ['nama_kategori' => 'Peralatan Dapur & Rumah Tangga', 'deskripsi' => 'Wajan teflon, panci, kotak makan, dan tumbler'],
            ['nama_kategori' => 'Alat Tulis & Kantor (ATK)', 'deskripsi' => 'Buku tulis, pulpen, map, dan perlengkapan sekolah'],
            ['nama_kategori' => 'Ibu & Bayi', 'deskripsi' => 'Popok bayi, susu formula, dan minyak telon'],
        ];

        foreach ($kategoriDasar as $item) {
            Kategori::firstOrCreate(['nama_kategori' => $item['nama_kategori']], $item);
        }

        $currentCount = Kategori::count();
        $remaining = max(0, $total - $currentCount);

        if ($remaining > 0) {
            $faker = Faker::create('id_ID');
            $batch = [];

            for ($i = 1; $i <= $remaining; $i++) {
                $batch[] = [
                    'nama_kategori' => 'Kategori '.$faker->unique()->word().' '.rand(100, 999),
                    'deskripsi' => 'Kategori produk '.$faker->sentence(),
                ];
            }

            DB::table('kategori')->insert($batch);
        }

        $this->command->info('Sukses! Total data kategori sekarang: '.Kategori::count());
    }
}
