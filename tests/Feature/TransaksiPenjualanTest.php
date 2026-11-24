<?php

use App\Models\Pengguna;
use App\Models\Promo;
use App\Models\TransaksiPenjualan;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->pelanggan = Pengguna::create([
        'nama_lengkap' => 'Pelanggan Uji',
        'username' => 'pelanggan_uji',
        'password' => bcrypt('secret'),
        'peran' => 'pelanggan',
    ]);

    $this->kasir = Pengguna::create([
        'nama_lengkap' => 'Kasir Uji',
        'username' => 'kasir_uji',
        'password' => bcrypt('secret'),
        'peran' => 'kasir',
    ]);

    $this->promo = Promo::create([
        'kode_promo' => 'PROMOTEST',
        'nama_promo' => 'Diskon Uji Coba',
        'potongan' => '15000',
        'tanggal_mulai' => now()->subDay()->toDateString(),
        'tanggal_selesai' => now()->addDays(7)->toDateString(),
        'status_aktif' => 'aktif',
    ]);
});

test('a. insert data baru melalui model', function () {
    $transaksi = TransaksiPenjualan::create([
        'nomor_transaksi' => 'PJ-TEST-001',
        'tanggal_penjualan' => now(),
        'id_pelanggan' => $this->pelanggan->id_pengguna,
        'id_kasir' => $this->kasir->id_pengguna,
        'id_promo' => $this->promo->id_promo,
        'total_pembayaran' => '150000',
        'status_transaksi' => 'proses',
    ]);

    expect($transaksi)->toBeInstanceOf(TransaksiPenjualan::class)
        ->and($transaksi->nomor_transaksi)->toBe('PJ-TEST-001');

    $this->assertDatabaseHas('transaksi_penjualan', [
        'nomor_transaksi' => 'PJ-TEST-001',
        'total_pembayaran' => '150000',
    ]);
});

test('b. mengambil seluruh baris pada tabel', function () {
    TransaksiPenjualan::create([
        'nomor_transaksi' => 'PJ-TEST-001',
        'tanggal_penjualan' => now(),
        'id_pelanggan' => $this->pelanggan->id_pengguna,
        'id_kasir' => $this->kasir->id_pengguna,
        'total_pembayaran' => '100000',
        'status_transaksi' => 'selesai',
    ]);

    TransaksiPenjualan::create([
        'nomor_transaksi' => 'PJ-TEST-002',
        'tanggal_penjualan' => now(),
        'id_pelanggan' => $this->pelanggan->id_pengguna,
        'id_kasir' => $this->kasir->id_pengguna,
        'total_pembayaran' => '200000',
        'status_transaksi' => 'proses',
    ]);

    $semuaTransaksi = TransaksiPenjualan::all();

    expect($semuaTransaksi)->toHaveCount(2);
});

test('c. memperbarui data pada satu baris tertentu', function () {
    $transaksi = TransaksiPenjualan::create([
        'nomor_transaksi' => 'PJ-TEST-UPDATE',
        'tanggal_penjualan' => now(),
        'id_pelanggan' => $this->pelanggan->id_pengguna,
        'id_kasir' => $this->kasir->id_pengguna,
        'total_pembayaran' => '100000',
        'status_transaksi' => 'proses',
    ]);

    $transaksi->update([
        'status_transaksi' => 'selesai',
        'total_pembayaran' => '120000',
    ]);

    $this->assertDatabaseHas('transaksi_penjualan', [
        'nomor_transaksi' => 'PJ-TEST-UPDATE',
        'status_transaksi' => 'selesai',
        'total_pembayaran' => '120000',
    ]);
});

test('d. menghapus satu baris tertentu', function () {
    $transaksi = TransaksiPenjualan::create([
        'nomor_transaksi' => 'PJ-TEST-DELETE',
        'tanggal_penjualan' => now(),
        'id_pelanggan' => $this->pelanggan->id_pengguna,
        'id_kasir' => $this->kasir->id_pengguna,
        'total_pembayaran' => '100000',
        'status_transaksi' => 'batal',
    ]);

    $id = $transaksi->id_penjualan;
    $transaksi->delete();

    $this->assertDatabaseMissing('transaksi_penjualan', [
        'id_penjualan' => $id,
    ]);
});
