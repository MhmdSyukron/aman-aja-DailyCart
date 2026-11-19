<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        ini_set('memory_limit', '-1');
        DB::disableQueryLog();

        // ================================================================
        // SILAKAN UBAH JUMLAH DATA PELANGGAN DI SINI:
        // ================================================================
        $totalPelanggan = 100000; // Tinggal ubah angka ini sesuka Anda
        // ================================================================

        $defaultPassword = Hash::make('password');

        // Akun utama per role untuk DailyCarts
        Pengguna::firstOrCreate(
            ['username' => 'pemilik'],
            [
                'nama_lengkap' => 'Bapak Handoko (Owner DailyCarts)',
                'password' => $defaultPassword,
                'peran' => 'pemilik',
                'no_telepon' => '081234567890',
                'alamat' => 'Jl. Kaliurang KM 5, Sleman, Yogyakarta',
            ]
        );

        Pengguna::firstOrCreate(
            ['username' => 'admin'],
            [
                'nama_lengkap' => 'Dewi Lestari (Admin Inventory DailyCarts)',
                'password' => $defaultPassword,
                'peran' => 'admin',
                'no_telepon' => '081234567891',
                'alamat' => 'Jl. Gejayan No. 24, Yogyakarta',
            ]
        );

        Pengguna::firstOrCreate(
            ['username' => 'kasir1'],
            [
                'nama_lengkap' => 'Rian Saputra (Kasir 1)',
                'password' => $defaultPassword,
                'peran' => 'kasir',
                'no_telepon' => '081234567892',
                'alamat' => 'Jl. Kusumanegara No. 15, Yogyakarta',
            ]
        );

        Pengguna::firstOrCreate(
            ['username' => 'kurir1'],
            [
                'nama_lengkap' => 'Budi Santoso (Kurir Delivery DailyCarts)',
                'password' => $defaultPassword,
                'peran' => 'kurir',
                'no_telepon' => '081234567893',
                'alamat' => 'Jl. Magelang KM 3, Yogyakarta',
            ]
        );

        // Tambah staf kasir dan kurir tambahan menggunakan factory jika belum ada
        if (Pengguna::where('peran', 'kasir')->count() < 10) {
            Pengguna::factory()->count(10)->create(['peran' => 'kasir']);
        }
        if (Pengguna::where('peran', 'kurir')->count() < 10) {
            Pengguna::factory()->count(10)->create(['peran' => 'kurir']);
        }

        // Seeding data pelanggan dengan sistem batch insert
        $this->command->info("Menambahkan {$totalPelanggan} data Pelanggan...");
        $bar = $this->command->getOutput()->createProgressBar($totalPelanggan);
        $bar->start();

        $chunkSize = 2500;
        $remaining = $totalPelanggan;
        $counter = Pengguna::max('id_pengguna') ?? 0;
        $faker = Faker::create('id_ID');

        while ($remaining > 0) {
            $currentChunk = min($chunkSize, $remaining);
            $data = [];

            for ($j = 0; $j < $currentChunk; $j++) {
                $counter++;
                $data[] = [
                    'nama_lengkap' => $faker->name(),
                    'username' => 'user'.$counter.'_'.$faker->unique()->lexify('????'),
                    'password' => $defaultPassword,
                    'peran' => 'pelanggan',
                    'no_telepon' => '08'.$faker->numerify('##########'),
                    'alamat' => $faker->address(),
                ];
            }

            DB::table('pengguna')->insert($data);
            unset($data);

            $bar->advance($currentChunk);
            $remaining -= $currentChunk;
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info('Sukses! Total data pengguna sekarang: '.Pengguna::count());
    }
}
