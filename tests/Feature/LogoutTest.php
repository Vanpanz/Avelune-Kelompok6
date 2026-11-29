<?php

use App\Models\User;

test('logging out ends the session and redirects to login', function () {
    $user = new User;

    $this->actingAs($user)
        ->withSession(['logout-test' => 'value'])
        ->post(route('logout'))
        ->assertRedirect(route('login'))
        ->assertSessionMissing('logout-test');

    $this->assertGuest();
});
