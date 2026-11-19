<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use App\Models\Promo;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        ini_set('memory_limit', '-1');
        DB::disableQueryLog();

        // ================================================================
        // SILAKAN UBAH JUMLAH DATA DUMMY ORDER DI SINI:
        // ================================================================
        $total = 150000; // 150.000 data dummy order
        // ================================================================

        // Ambil ID pengguna & promo yang sudah ada di database
        $pelangganIds = Pengguna::where('peran', 'pelanggan')->pluck('id_pengguna')->all();
        if (empty($pelangganIds)) {
            $pelangganIds = Pengguna::pluck('id_pengguna')->all();
        }

        $kasirIds = Pengguna::whereIn('peran', ['kasir', 'admin'])->pluck('id_pengguna')->all();
        if (empty($kasirIds)) {
            $kasirIds = Pengguna::pluck('id_pengguna')->all();
        }

        $promoIds = Promo::where('status_aktif', 'aktif')->pluck('id_promo')->all();

        if (empty($pelangganIds)) {
            $this->command->error('Data pengguna masih kosong! Harap isi data pengguna terlebih dahulu.');

            return;
        }

        $chunkSize = 2500; // Insert 2.500 baris per query
        $statuses = ['selesai', 'selesai', 'selesai', 'proses', 'batal'];

        $this->command->info("Memulai seeding {$total} data ke tabel 'orders'...");
        $bar = $this->command->getOutput()->createProgressBar($total);
        $bar->start();

        $faker = Faker::create('id_ID');
        $counter = DB::table('orders')->count() + 1;
        $remaining = $total;

        while ($remaining > 0) {
            $currentChunk = min($chunkSize, $remaining);
            $batchData = [];

            for ($i = 0; $i < $currentChunk; $i++) {
                $batchData[] = [
                    'nomor_transaksi' => 'ORD-'.date('Ymd').'-'.str_pad($counter, 7, '0', STR_PAD_LEFT),
                    'tanggal_penjualan' => $faker->dateTimeBetween('-1 years', 'now')->format('Y-m-d H:i:s'),
                    'id_pelanggan' => $pelangganIds[array_rand($pelangganIds)],
                    'id_kasir' => ! empty($kasirIds) ? $kasirIds[array_rand($kasirIds)] : null,
                    'id_promo' => (! empty($promoIds) && rand(1, 100) <= 25) ? $promoIds[array_rand($promoIds)] : null,
                    'total_pembayaran' => (string) (rand(5, 200) * 25000),
                    'status_transaksi' => $statuses[array_rand($statuses)],
                ];

                $counter++;
            }

            DB::table('orders')->insert($batchData);
            unset($batchData);

            $bar->advance($currentChunk);
            $remaining -= $currentChunk;
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info('Selesai! Total data orders sekarang: '.DB::table('orders')->count());
    }
}
