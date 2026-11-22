<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Pengguna;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'nomor_transaksi' => 'PJ-'.fake()->dateTimeBetween('-6 months', 'now')->format('Ymd').'-'.fake()->unique()->numberBetween(1000, 99999),
            'tanggal_penjualan' => fake()->dateTimeBetween('-6 months', 'now'),
            'id_pelanggan' => Pengguna::factory(),
            'id_kasir' => Pengguna::factory(),
            'id_promo' => null,
            'total_pembayaran' => fake()->numberBetween(5, 100) * 50000,
            'status_transaksi' => fake()->randomElement(['selesai', 'selesai', 'selesai', 'proses', 'batal']),
        ];
    }
}
