<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'package_id' => Package::factory(),
            'order_number' => (string) Str::ulid(),
            'package_name' => 'بسته آزمایشی',
            'package_access_days' => 365,
            'amount_irr' => 14900000,
            'status' => Order::STATUS_PENDING,
            'gateway' => 'zarinpal',
            'authority' => null,
            'reference_id' => null,
            'paid_at' => null,
            'expires_at' => null,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (): array => [
            'status' => Order::STATUS_PAID,
            'authority' => fake()->unique()->bothify('A###########################'),
            'reference_id' => fake()->unique()->numerify('##########'),
            'paid_at' => now(),
        ]);
    }
}
