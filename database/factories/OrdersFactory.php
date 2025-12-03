<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Order;

class OrdersFactory extends Factory
{
    protected $model = Order::class;
    public function definition(): array
    {
        return [
            'user_id' => User::factory(), // Otomatis buat user jika belum ada
            'total_price' => fake()->numberBetween(50000, 500000),
        ];
    }
}
