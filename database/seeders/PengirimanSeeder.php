<?php

namespace Database\Seeders;

use App\Models\Orders;
use App\Models\Pengguna;
use App\Models\Pengiriman;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PengirimanSeeder extends Seeder
{
    public function run(): void
    {
        ini_set('memory_limit', '-1');
        DB::disableQueryLog();

        // ================================================================
        // SILAKAN UBAH JUMLAH DATA DUMMY PENGIRIMAN DI SINI:
        // ================================================================
        $total = 100; // Tinggal ubah angka ini sesuka Anda
        // ================================================================

        // Ambil order yang belum memiliki pengiriman
        $usedOrderIds = Pengiriman::pluck('id_penjualan')->all();
        $availableOrderIds = Orders::whereNotIn('id_penjualan', $usedOrderIds)
            ->where('status_transaksi', '!=', 'batal')
            ->take($total)
            ->pluck('id_penjualan')
            ->all();

        if (empty($availableOrderIds)) {
            $this->command->error('Tidak ada order yang tersedia untuk dibuatkan pengiriman. Pastikan seeder OrderSeeder sudah dijalankan!');

            return;
        }

        $kurirIds = Pengguna::where('peran', 'kurir')->pluck('id_pengguna')->all();
        if (empty($kurirIds)) {
            $kurirIds = Pengguna::pluck('id_pengguna')->all();
        }

        $faker = Faker::create('id_ID');
        $actualTotal = min(count($availableOrderIds), $total);

        $this->command->info("Menambahkan {$actualTotal} data Pengiriman...");
        $bar = $this->command->getOutput()->createProgressBar($actualTotal);
        $bar->start();

        $chunkSize = 2500;
        $orderChunks = array_chunk($availableOrderIds, $chunkSize);

        foreach ($orderChunks as $chunk) {
            $batch = [];
            foreach ($chunk as $idPenjualan) {
                $status = $faker->randomElement(['diproses', 'dikirim', 'terkirim', 'terkirim']);
                $batch[] = [
                    'id_penjualan' => $idPenjualan,
                    'id_kurir' => ! empty($kurirIds) ? $kurirIds[array_rand($kurirIds)] : null,
                    'alamat_tujuan' => $faker->address(),
                    'nomor_resi' => 'RESI-DC-'.strtoupper($faker->bothify('##??####')),
                    'tanggal_kirim' => $status !== 'diproses' ? $faker->dateTimeBetween('-1 months', 'now')->format('Y-m-d H:i:s') : null,
                    'status_pengiriman' => $status,
                ];
            }

            DB::table('pengiriman')->insert($batch);
            unset($batch);
            $bar->advance(count($chunk));
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info('Sukses! Total data pengiriman sekarang: '.Pengiriman::count());
    }
}
