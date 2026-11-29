<?php

namespace Database\Factories;

use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'room_number' => fake()->unique()->numerify('###'),
            'suite_name' => fake()->words(2, true).' Suite',
            'guest_capacity' => 2,
            'status' => Room::STATUS_AVAILABLE,
        ];
    }
}
