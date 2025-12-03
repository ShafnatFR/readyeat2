<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Menus;

class MenusFactory extends Factory
{
    protected $model = Menus::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'price' => fake()->numberBetween(10000, 100000),
            'image' => fake()->imageUrl(640, 480, 'food'),
            'isAvaible' => true,
        ];
    }
}
