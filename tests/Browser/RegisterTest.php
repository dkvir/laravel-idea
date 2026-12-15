<?php

declare(strict_types=1);

it('Registers a new user', function () {
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'john@example.com')
        ->fill('password', 'password')
        ->click('Create account')
        ->assertPathIs('/')
        ->assertSee('Welcome, John Doe!')
        ->assertSee('Logout');
});
