<?php

use App\Models\User;
use App\Models\UserType;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

test('users can authenticate using the login screen', function () {
    UserType::factory()->create(['id' => 1, 'type' => 'player']);
    $user = User::factory()->create(['user_type_id' => 1]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    UserType::factory()->create(['id' => 1, 'type' => 'player']);
    $user = User::factory()->create(['user_type_id' => 1]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    UserType::factory()->create(['id' => 1, 'type' => 'player']);
    $user = User::factory()->create(['user_type_id' => 1]);

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});
