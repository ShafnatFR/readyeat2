<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Payment::class;
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'prof_image' => fake()->imageUrl(), // Simulasi path gambar bukti transfer
            'amount' => fake()->numberBetween(50000, 500000),
        ];
    }
}
