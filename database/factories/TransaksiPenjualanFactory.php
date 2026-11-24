<?php

namespace Database\Factories;

use App\Models\TransaksiPenjualan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TransaksiPenjualan>
 */
class TransaksiPenjualanFactory extends Factory
{
    protected $model = TransaksiPenjualan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static $sequence = 1;

        $statuses = ['selesai', 'selesai', 'selesai', 'proses', 'batal'];
        $promoIds = [null, null, null, 1, 2, 3, 4, 5, 6, 7, 8];

        return [
            'nomor_transaksi' => 'PJ-'.date('Ymd').'-'.str_pad($sequence++, 8, '0', STR_PAD_LEFT),
            'tanggal_penjualan' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d H:i:s'),
            'id_pelanggan' => fake()->numberBetween(1, 100024),
            'id_kasir' => fake()->randomElement([2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]),
            'id_promo' => fake()->randomElement($promoIds),
            'total_pembayaran' => (string) (fake()->numberBetween(2, 100) * 25000),
            'status_transaksi' => fake()->randomElement($statuses),
        ];
    }
}
