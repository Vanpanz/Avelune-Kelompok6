<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['room_number' => '101', 'suite_name' => 'Mistwood Suite'],
            ['room_number' => '102', 'suite_name' => 'Willowmere Suite'],
            ['room_number' => '103', 'suite_name' => 'Evermist Suite'],
        ] as $room) {
            Room::firstOrCreate(
                ['room_number' => $room['room_number']],
                [
                    'suite_name' => $room['suite_name'],
                    'guest_capacity' => 2,
                    'status' => Room::STATUS_AVAILABLE,
                ],
            );
        }
    }
}
