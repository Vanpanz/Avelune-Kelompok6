<?php

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeAdminManagementUser(): User
{
    $user = User::factory()->create();
    $user->forceFill(['role' => User::ROLE_ADMIN])->save();

    return $user;
}

test('admins can view edit and permanently delete bookings', function () {
    $admin = makeAdminManagementUser();
    $reservation = Reservation::factory()->create([
        'guest_name' => 'Avelune Test Guest',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.bookings.show', $reservation))
        ->assertSuccessful()
        ->assertSee('Avelune Test Guest');

    $this->get(route('admin.bookings.edit', $reservation))
        ->assertSuccessful()
        ->assertSee('Edit Booking');

    $this->put(route('admin.bookings.update', $reservation), [
        'guest_name' => 'Updated Guest',
        'contact' => 'updated@example.com',
        'room_name' => 'Willowmere Suite',
        'check_in' => now()->addDays(2)->toDateString(),
        'check_out' => now()->addDays(4)->toDateString(),
        'guest_count' => 2,
        'notes' => 'Updated by admin.',
        'status' => 'cancelled',
    ])->assertRedirect(route('admin.cancelled-room'));

    expect($reservation->fresh()->guest_name)->toBe('Updated Guest')
        ->and($reservation->fresh()->status)->toBe('cancelled');

    $this->delete(route('admin.bookings.destroy', $reservation))
        ->assertRedirect(route('admin.cancelled-room'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('reservations', ['id' => $reservation->id]);
});

test('admins can create view edit and delete rooms', function () {
    $admin = makeAdminManagementUser();

    $this->actingAs($admin)
        ->get(route('admin.rooms.create'))
        ->assertSuccessful()
        ->assertSee('New Room');

    $this->post(route('admin.rooms.store'), [
        'room_number' => '804',
        'suite_name' => 'Fern Suite',
        'guest_capacity' => 3,
        'status' => Room::STATUS_AVAILABLE,
    ])->assertRedirect(route('admin.available-room'));

    $room = Room::query()->where('room_number', '804')->firstOrFail();

    $this->get(route('admin.rooms.show', $room))
        ->assertSuccessful()
        ->assertSee('Fern Suite');

    $this->put(route('admin.rooms.update', $room), [
        'room_number' => '804',
        'suite_name' => 'Fernwood Suite',
        'guest_capacity' => 4,
        'status' => Room::STATUS_MAINTENANCE,
    ])->assertRedirect(route('admin.available-room'));

    expect($room->fresh()->suite_name)->toBe('Fernwood Suite')
        ->and($room->fresh()->status)->toBe(Room::STATUS_MAINTENANCE);

    $this->delete(route('admin.rooms.destroy', $room))
        ->assertRedirect(route('admin.available-room'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
});

test('room and booking management is forbidden to regular users', function () {
    $user = User::factory()->create();
    $reservation = Reservation::factory()->create();
    $room = Room::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.bookings.show', $reservation))
        ->assertForbidden();

    $this->get(route('admin.rooms.edit', $room))
        ->assertForbidden();
});
