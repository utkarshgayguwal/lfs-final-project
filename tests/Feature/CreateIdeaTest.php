<?php

use App\Models\Idea;
use App\Models\User;

it('user can add new idea', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    visit('/ideas')
        ->click('@button-create-idea')
        ->fill('title', 'My New Idea')
        ->click('@button-status-completed')
        ->fill('description', 'This is an description')
        ->click('Create')
        ->assertPathIs('/ideas');

    // expect(Idea::count())->toBe(1);
    expect($user->ideas()->first())->toMatchArray([
        'title' => 'My New Idea',
        'status' => 'completed',
        'description' => 'This is an description',
    ]);
});
