<?php

namespace Database\Seeders;

use App\Models\DetailPembelian;
use App\Models\Pengguna;
use App\Models\Produk;
use App\Models\Supplier;
use App\Models\TransaksiPembelian;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransaksiPembelianSeeder extends Seeder
{
    public function run(): void
    {
        ini_set('memory_limit', '-1');
        DB::disableQueryLog();

        // ================================================================
        // SILAKAN UBAH JUMLAH DATA TRANSAKSI PEMBELIAN DI SINI:
        // ================================================================
        $total = 100; // Tinggal ubah angka ini sesuka Anda
        // ================================================================

        $supplierIds = Supplier::pluck('id_supplier')->all();
        $adminIds = Pengguna::whereIn('peran', ['admin', 'pemilik'])->pluck('id_pengguna')->all();
        $produks = Produk::all();

        if (empty($supplierIds) || empty($adminIds) || $produks->isEmpty()) {
            $this->command->error('Pastikan tabel supplier, pengguna, dan produk sudah memiliki data terlebih dahulu!');

            return;
        }

        $faker = Faker::create('id_ID');

        $this->command->info("Menambahkan {$total} data Transaksi Pembelian Stok (Restock)...");
        $bar = $this->command->getOutput()->createProgressBar($total);
        $bar->start();

        for ($i = 1; $i <= $total; $i++) {
            $nomorTransaksi = 'PB-'.date('Ymd').'-'.str_pad($i, 5, '0', STR_PAD_LEFT);

            $pembelian = TransaksiPembelian::create([
                'nomor_transaksi' => $nomorTransaksi,
                'tanggal_pembelian' => $faker->dateTimeBetween('-1 years', 'now')->format('Y-m-d H:i:s'),
                'id_supplier' => $supplierIds[array_rand($supplierIds)],
                'id_pengguna' => $adminIds[array_rand($adminIds)],
                'total_biaya' => '0',
            ]);

            $totalBiaya = 0;
            $itemsCount = rand(1, 4);
            $selectedProduks = $produks->random(min($itemsCount, $produks->count()));

            foreach ($selectedProduks as $produk) {
                $jumlah = rand(10, 100);
                $hargaBeli = $produk->harga_beli;
                $subtotal = $jumlah * $hargaBeli;

                DetailPembelian::create([
                    'id_pembelian' => $pembelian->id_pembelian,
                    'id_produk' => $produk->id_produk,
                    'jumlah' => $jumlah,
                    'harga_beli_satuan' => (string) $hargaBeli,
                    'subtotal' => (string) $subtotal,
                ]);

                $totalBiaya += $subtotal;
            }

            $pembelian->update(['total_biaya' => (string) $totalBiaya]);
            $bar->advance();
        }

        $bar->finish();
        $this->command->newLine();
        $this->command->info('Sukses! Total transaksi pembelian sekarang: '.TransaksiPembelian::count());
    }
}
