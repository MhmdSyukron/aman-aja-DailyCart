<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use App\Models\Promo;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransaksiPenjualanBesarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Menghasilkan minimal 150.000 data dummy pada tabel transaksi_penjualan.
     */
    public function run(): void
    {
        ini_set('memory_limit', '1024M');
        set_time_limit(0);

        // Matikan query logging untuk efisiensi RAM dan performa
        DB::disableQueryLog();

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
            $this->command->error('Data pengguna masih kosong! Harap seed pengguna terlebih dahulu.');

            return;
        }

        $totalData = 150000; // Minimal 150.000 data dummy
        $chunkSize = 2500;   // Batch insert 2.500 baris per query
        $totalChunks = (int) ceil($totalData / $chunkSize);

        $statuses = ['selesai', 'selesai', 'selesai', 'proses', 'batal'];

        $this->command->info("Memulai seeding 150.000 data dummy ke tabel 'transaksi_penjualan'...");
        $bar = $this->command->getOutput()->createProgressBar($totalData);
        $bar->start();

        // Cari nomor awal transaksi agar unik
        $existingCount = DB::table('transaksi_penjualan')->count();
        $counter = $existingCount + 1;

        $faker = Factory::create('id_ID');

        for ($chunk = 0; $chunk < $totalChunks; $chunk++) {
            $batchData = [];

            for ($i = 0; $i < $chunkSize; $i++) {
                $batchData[] = [
                    'nomor_transaksi' => 'TRX-'.date('Ymd').'-'.str_pad($counter, 8, '0', STR_PAD_LEFT),
                    'tanggal_penjualan' => $faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d H:i:s'),
                    'id_pelanggan' => $pelangganIds[array_rand($pelangganIds)],
                    'id_kasir' => ! empty($kasirIds) ? $kasirIds[array_rand($kasirIds)] : null,
                    'id_promo' => (! empty($promoIds) && rand(1, 100) <= 30) ? $promoIds[array_rand($promoIds)] : null,
                    'total_pembayaran' => (string) (rand(2, 80) * 25000),
                    'status_transaksi' => $statuses[array_rand($statuses)],
                ];

                $counter++;
            }

            // Insert batch langsung ke tabel transaksi_penjualan
            DB::table('transaksi_penjualan')->insert($batchData);

            unset($batchData);
            $bar->advance($chunkSize);
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info("Selesai! 150.000 data dummy berhasil dimasukkan ke tabel 'transaksi_penjualan'.");
    }
}
