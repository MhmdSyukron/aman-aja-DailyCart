<?php

namespace Database\Seeders;

use App\Models\PengeluaranOperasional;
use App\Models\Pengguna;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PengeluaranOperasionalSeeder extends Seeder
{
    public function run(): void
    {
        ini_set('memory_limit', '-1');
        DB::disableQueryLog();

        // ================================================================
        // SILAKAN UBAH JUMLAH DATA DUMMY PENGELUARAN DI SINI:
        // ================================================================
        $total = 100; // Tinggal ubah angka ini sesuka Anda
        // ================================================================

        $adminIds = Pengguna::whereIn('peran', ['admin', 'pemilik'])->pluck('id_pengguna')->all();
        if (empty($adminIds)) {
            $adminIds = Pengguna::pluck('id_pengguna')->all();
        }

        if (empty($adminIds)) {
            $this->command->error('Tabel pengguna masih kosong!');

            return;
        }

        $faker = Faker::create('id_ID');

        $this->command->info("Menambahkan {$total} data Pengeluaran Operasional...");
        $bar = $this->command->getOutput()->createProgressBar($total);
        $bar->start();

        $chunkSize = 2500;
        $remaining = $total;
        $jenisList = ['listrik', 'sewa', 'gaji', 'operasional'];

        while ($remaining > 0) {
            $currentChunk = min($chunkSize, $remaining);
            $batch = [];

            for ($i = 0; $i < $currentChunk; $i++) {
                $batch[] = [
                    'id_pengguna' => $adminIds[array_rand($adminIds)],
                    'tanggal_pengeluaran' => $faker->dateTimeBetween('-1 years', 'now')->format('Y-m-d'),
                    'jenis_pengeluaran' => $jenisList[array_rand($jenisList)],
                    'nominal' => rand(50, 5000) * 10000,
                    'keterangan' => 'Biaya operasional '.$faker->sentence(),
                ];
            }

            DB::table('pengeluaran_operasional')->insert($batch);
            unset($batch);

            $bar->advance($currentChunk);
            $remaining -= $currentChunk;
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info('Sukses! Total pengeluaran operasional sekarang: '.PengeluaranOperasional::count());
    }
}
