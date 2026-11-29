<?php

namespace Database\Factories;

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $checkIn = fake()->dateTimeBetween('+1 day', '+1 month');

        return [
            'user_id' => User::factory(),
            'guest_name' => fake()->name(),
            'contact' => fake()->safeEmail(),
            'room_name' => 'Mistwood Suite',
            'check_in' => $checkIn->format('Y-m-d'),
            'check_out' => (clone $checkIn)->modify('+2 days')->format('Y-m-d'),
            'guest_count' => 2,
            'notes' => fake()->optional()->sentence(),
            'status' => 'pending',
        ];
    }
}
