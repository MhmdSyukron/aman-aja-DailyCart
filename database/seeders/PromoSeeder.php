<?php

namespace Database\Seeders;

use App\Models\Promo;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
        // ================================================================
        // SILAKAN UBAH JUMLAH DATA DUMMY PROMO DI SINI:
        // ================================================================
        $total = 100; // Tinggal ubah angka ini sesuka Anda
        // ================================================================

        $promos = [
            [
                'kode_promo' => 'DAILYCARTS10',
                'nama_promo' => 'Voucher Sambutan Pengguna Baru DailyCarts',
                'potongan' => 15000,
                'tanggal_mulai' => now()->subDays(10)->format('Y-m-d'),
                'tanggal_selesai' => now()->addDays(30)->format('Y-m-d'),
                'status_aktif' => 'aktif',
            ],
            [
                'kode_promo' => 'BELANJAHEMAT',
                'nama_promo' => 'Diskon Belanja Sembako & Kebutuhan Rumah',
                'potongan' => 20000,
                'tanggal_mulai' => now()->subDays(5)->format('Y-m-d'),
                'tanggal_selesai' => now()->addDays(20)->format('Y-m-d'),
                'status_aktif' => 'aktif',
            ],
            [
                'kode_promo' => 'WEEKENDDEAL',
                'nama_promo' => 'Promo Spesial Belanja Akhir Pekan',
                'potongan' => 25000,
                'tanggal_mulai' => now()->startOfWeek()->format('Y-m-d'),
                'tanggal_selesai' => now()->endOfWeek()->format('Y-m-d'),
                'status_aktif' => 'aktif',
            ],
            [
                'kode_promo' => 'MEMBERVIP',
                'nama_promo' => 'Potongan Eksklusif Member Prioritas DailyCarts',
                'potongan' => 50000,
                'tanggal_mulai' => now()->startOfMonth()->format('Y-m-d'),
                'tanggal_selesai' => now()->endOfMonth()->format('Y-m-d'),
                'status_aktif' => 'aktif',
            ],
            [
                'kode_promo' => 'PAYDAYSERU',
                'nama_promo' => 'Promo Gajian Murah Meriah DailyCarts',
                'potongan' => 35000,
                'tanggal_mulai' => now()->subDays(2)->format('Y-m-d'),
                'tanggal_selesai' => now()->addDays(10)->format('Y-m-d'),
                'status_aktif' => 'aktif',
            ],
        ];

        foreach ($promos as $item) {
            Promo::firstOrCreate(['kode_promo' => $item['kode_promo']], $item);
        }

        $currentCount = Promo::count();
        $remaining = max(0, $total - $currentCount);

        if ($remaining > 0) {
            $faker = Faker::create('id_ID');
            $batch = [];

            for ($i = 1; $i <= $remaining; $i++) {
                $batch[] = [
                    'kode_promo' => 'PROMO'.rand(1000, 9999).$faker->unique()->lexify('???'),
                    'nama_promo' => 'Promo Diskon '.$faker->words(3, true),
                    'potongan' => rand(5, 50) * 1000,
                    'tanggal_mulai' => now()->subDays(rand(1, 30))->format('Y-m-d'),
                    'tanggal_selesai' => now()->addDays(rand(5, 60))->format('Y-m-d'),
                    'status_aktif' => $faker->randomElement(['aktif', 'aktif', 'tidak aktif']),
                ];
            }

            DB::table('promo')->insert($batch);
        }

        $this->command->info('Sukses! Total data promo sekarang: '.Promo::count());
    }
}
