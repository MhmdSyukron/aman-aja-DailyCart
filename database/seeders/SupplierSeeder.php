<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        // ================================================================
        // SILAKAN UBAH JUMLAH DATA DUMMY SUPPLIER DI SINI:
        // ================================================================
        $total = 30; // Tinggal ubah angka ini sesuka Anda
        // ================================================================

        $suppliers = [
            [
                'nama_supplier' => 'PT Unilever Indonesia Distributor',
                'kontak' => '021-5262112',
                'alamat' => 'BSD City, Tangerang',
                'informasi_pemasok' => 'Pemasok resmi sabun, sampo, dan deterjen',
            ],
            [
                'nama_supplier' => 'PT Indofood CBP Sukses Makmur',
                'kontak' => '021-57958822',
                'alamat' => 'Sudirman Plaza, Jakarta Selatan',
                'informasi_pemasok' => 'Pemasok mie instan, biskuit, dan snack',
            ],
            [
                'nama_supplier' => 'PT Wings Surya Kencana',
                'kontak' => '031-8438281',
                'alamat' => 'Jl. Kalisosok Kidul, Surabaya',
                'informasi_pemasok' => 'Pemasok sabun cuci piring dan deterjen',
            ],
            [
                'nama_supplier' => 'PT Mayora Indah Retail',
                'kontak' => '021-80637000',
                'alamat' => 'Jl. Tomang Raya, Jakarta Barat',
                'informasi_pemasok' => 'Pemasok kopi instan, permen, dan biskuit',
            ],
            [
                'nama_supplier' => 'CV Mitra Elektronik Nusantara',
                'kontak' => '021-6598822',
                'alamat' => 'Mangga Dua Mall Blok C, Jakarta Pusat',
                'informasi_pemasok' => 'Pemasok kipas angin, blender, dan kabel charger',
            ],
            [
                'nama_supplier' => 'PT Prima Garment Textile',
                'kontak' => '022-7561234',
                'alamat' => 'Kawasan Industri Majalaya, Bandung',
                'informasi_pemasok' => 'Konveksi dan pemasok kaos polos serta kemeja',
            ],
        ];

        foreach ($suppliers as $item) {
            Supplier::firstOrCreate(['nama_supplier' => $item['nama_supplier']], $item);
        }

        $currentCount = Supplier::count();
        $remaining = max(0, $total - $currentCount);

        if ($remaining > 0) {
            $faker = Faker::create('id_ID');
            $batch = [];

            for ($i = 1; $i <= $remaining; $i++) {
                $batch[] = [
                    'nama_supplier' => 'PT '.$faker->company().' '.rand(100, 999),
                    'kontak' => '08'.$faker->numerify('##########'),
                    'alamat' => $faker->address(),
                    'informasi_pemasok' => 'Pemasok produk '.$faker->words(3, true),
                ];
            }

            DB::table('supplier')->insert($batch);
        }

        $this->command->info('Sukses! Total data supplier sekarang: '.Supplier::count());
    }
}
