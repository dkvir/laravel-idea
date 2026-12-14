<?php

use App\Models\User;

it('logs in a new user', function () {

    User::factory()->create([
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => bcrypt('password'),
    ]);

    visit('/login')
        ->fill('email', 'john@example.com')
        ->fill('password', 'password')
        ->click('@login-button')
        ->assertPathIs('/')
        ->assertSee('Welcome, John Doe!')
        ->assertSee('Logout');
});

it('logs out a user', function () {

    $user = User::factory()->create([
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => bcrypt('password'),
    ]);

    $this->actingAs($user);

    visit('/')
        ->click('Logout')
        ->assertPathIs('/');

        $this->assertGuest();
});
