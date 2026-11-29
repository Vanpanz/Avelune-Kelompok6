<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;

uses(RefreshDatabase::class);

test('new registrations are authenticated as regular users and cannot choose an admin role', function () {
    $this->post(route('register.store'), [
        'name' => 'New Guest',
        'email' => 'guest@example.com',
        'password' => 'AveluneGuest123',
        'password_confirmation' => 'AveluneGuest123',
        'role' => User::ROLE_ADMIN,
    ])->assertRedirect(route('home'));

    $user = User::query()->where('email', 'guest@example.com')->firstOrFail();

    expect($user->role)->toBe(User::ROLE_USER)
        ->and(Hash::check('AveluneGuest123', $user->password))->toBeTrue();

    $this->assertAuthenticatedAs($user);
});

test('a regular user is redirected to the user home after login', function () {
    $user = User::factory()->create([
        'email' => 'guest@example.com',
    ]);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('home'));

    $this->assertAuthenticatedAs($user);
});

test('an admin is redirected to admin bookings after login', function () {
    $admin = User::factory()->create([
        'email' => 'admin@example.com',
    ]);
    $admin->forceFill(['role' => User::ROLE_ADMIN])->save();

    $this->post(route('login.store'), [
        'email' => $admin->email,
        'password' => 'password',
    ])->assertRedirect(route('admin.bookings'));

    $this->assertAuthenticatedAs($admin);
});

test('admin pages reject guests and regular users', function () {
    $this->get(route('admin.bookings'))
        ->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())
        ->get(route('admin.bookings'))
        ->assertForbidden();
});

test('guests cannot open or submit reservations', function () {
    $this->get(route('reservation'))
        ->assertRedirect(route('login'));

    $this->post(route('reservation.store'))
        ->assertRedirect(route('login'));
});

test('admin pages are available to admins', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => User::ROLE_ADMIN])->save();

    $this->actingAs($admin)
        ->get(route('admin.bookings'))
        ->assertSuccessful();
});

test('failed login returns an error and does not authenticate the guest', function () {
    $this->post(route('login.store'), [
        'email' => 'missing@example.com',
        'password' => 'incorrect',
    ])->assertRedirect()
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('google login redirects an existing admin to admin bookings', function () {
    config([
        'services.google.client_id' => 'test-client-id',
        'services.google.client_secret' => 'test-client-secret',
    ]);

    $admin = User::factory()->create([
        'email' => 'admin@example.com',
    ]);
    $admin->forceFill(['role' => User::ROLE_ADMIN])->save();

    Socialite::fake('google', SocialiteUser::fake([
        'email' => $admin->email,
        'email_verified' => true,
    ]));

    $this->get(route('google.callback'))
        ->assertRedirect(route('admin.bookings'));

    $this->assertAuthenticatedAs($admin);
});
