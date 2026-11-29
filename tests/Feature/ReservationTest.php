<?php

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('an authenticated user can submit a reservation request', function () {
    $user = User::factory()->create();
    $checkIn = now()->addDay()->toDateString();
    $checkOut = now()->addDays(3)->toDateString();

    $response = $this->actingAs($user)->post(route('reservation.store'), [
        'room_name' => 'Mistwood Suite',
        'guest_name' => 'Avelune Guest',
        'contact' => 'guest@example.com',
        'check_in' => $checkIn,
        'check_out' => $checkOut,
        'guest_count' => 2,
        'notes' => 'A quiet room, please.',
    ]);

    $response->assertRedirect(route('profiles'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('reservations', [
        'user_id' => $user->id,
        'guest_name' => 'Avelune Guest',
        'contact' => 'guest@example.com',
        'room_name' => 'Mistwood Suite',
        'check_in' => $checkIn,
        'check_out' => $checkOut,
        'guest_count' => 2,
        'notes' => 'A quiet room, please.',
        'status' => 'pending',
    ]);

    expect(Reservation::count())->toBe(1);
});

test('a user reservation appears in admin bookings and moves to cancelled bookings when cancelled', function () {
    $user = User::factory()->create();
    $admin = User::factory()->create();
    $admin->forceFill(['role' => User::ROLE_ADMIN])->save();
    $checkIn = now()->addDay()->toDateString();
    $checkOut = now()->addDays(3)->toDateString();

    $this->actingAs($user)->post(route('reservation.store'), [
        'room_name' => 'Mistwood Suite',
        'guest_name' => 'Shared Booking Guest',
        'contact' => 'guest@example.com',
        'check_in' => $checkIn,
        'check_out' => $checkOut,
        'guest_count' => 2,
    ])->assertRedirect(route('profiles'));

    $reservation = Reservation::query()->whereBelongsTo($user)->firstOrFail();

    $this->actingAs($admin)
        ->get(route('admin.bookings'))
        ->assertSuccessful()
        ->assertSee('Shared Booking Guest');

    $this->actingAs($user)
        ->patch(route('reservation.cancel', $reservation))
        ->assertRedirect(route('profiles'));

    $this->actingAs($admin)
        ->get(route('admin.bookings'))
        ->assertSuccessful()
        ->assertDontSee('Shared Booking Guest');

    $this->get(route('admin.cancelled-room'))
        ->assertSuccessful()
        ->assertSee('Shared Booking Guest')
        ->assertSee('Cancelled');
});

test('a reservation cannot be submitted with a checkout before check-in', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->from(route('reservation'))
        ->post(route('reservation.store'), [
            'room_name' => 'Mistwood Suite',
            'guest_name' => 'Avelune Guest',
            'contact' => 'guest@example.com',
            'check_in' => now()->addDays(2)->toDateString(),
            'check_out' => now()->addDay()->toDateString(),
            'guest_count' => 1,
        ])
        ->assertRedirect(route('reservation'))
        ->assertSessionHasErrors('check_out');

    expect(Reservation::count())->toBe(0);
});

test('a user can cancel their own pending reservation', function () {
    $user = User::factory()->create();
    $reservation = Reservation::create([
        'user_id' => $user->id,
        'room_name' => 'Mistwood Suite',
        'guest_name' => 'Avelune Guest',
        'contact' => 'guest@example.com',
        'check_in' => now()->addDay()->toDateString(),
        'check_out' => now()->addDays(3)->toDateString(),
        'guest_count' => 2,
        'status' => 'pending',
    ]);

    $this->actingAs($user)
        ->patch(route('reservation.cancel', $reservation))
        ->assertRedirect(route('profiles'))
        ->assertSessionHas('success');

    expect($reservation->fresh()->status)->toBe('cancelled');

    $this->get(route('profiles'))
        ->assertSuccessful()
        ->assertDontSee('Avelune Guest');

    $this->assertDatabaseHas('reservations', [
        'id' => $reservation->id,
        'status' => 'cancelled',
    ]);
});

test('a user cannot cancel another user reservation', function () {
    $owner = User::factory()->create();
    $anotherUser = User::factory()->create();
    $reservation = Reservation::create([
        'user_id' => $owner->id,
        'room_name' => 'Mistwood Suite',
        'guest_name' => 'Avelune Guest',
        'contact' => 'guest@example.com',
        'check_in' => now()->addDay()->toDateString(),
        'check_out' => now()->addDays(3)->toDateString(),
        'guest_count' => 2,
        'status' => 'pending',
    ]);

    $this->actingAs($anotherUser)
        ->patch(route('reservation.cancel', $reservation))
        ->assertNotFound();

    expect($reservation->fresh()->status)->toBe('pending');
});
