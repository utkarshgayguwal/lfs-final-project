<?php

use App\Models\User;

beforeEach(function () {
    User::query()->delete();
});

it('can register a new user', function () {
    visit('/register')
        ->assertSee('Register an account')
        ->assertNoJavaScriptErrors()
        ->fill('name', 'John Doe')
        ->fill('email', 'john@example.com')
        ->fill('password', 'password123')
        ->click('Create Account')
        ->assertPathIs('/');

    $this->assertAuthenticated();
});

it('can login with valid credentials', function () {
    User::create([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => bcrypt('password123'),
    ]);

    visit('/login')
        ->assertSee('Sign In')
        ->assertNoJavaScriptErrors()
        ->fill('email', 'jane@example.com')
        ->fill('password', 'password123')
        ->click('@login-button')
        ->assertPathIs('/');

    $this->assertAuthenticated();
});

it('shows error with invalid credentials', function () {
    User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    visit('/login')
        ->fill('email', 'test@example.com')
        ->fill('password', 'wrongpassword')
        ->click('@login-button')
        ->assertSee('We were unable to authenticate');

    $this->assertGuest();
});

it('can logout', function () {
    $this->actingAs(User::factory()->create());

    $this->post('/logout')
        ->assertRedirect('/login');

    $this->assertGuest();
});
