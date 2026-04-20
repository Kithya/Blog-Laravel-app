<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('an authenticated user can create a chirp', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post('/chirps', [
            'message' => 'Testing a fresh chirp.',
        ]);

    $response->assertRedirect('/');

    $this->assertDatabaseHas('chirps', [
        'user_id' => $user->id,
        'message' => 'Testing a fresh chirp.',
    ]);
});

test('a user cannot delete another users chirp', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $chirp = $owner->chirps()->create([
        'message' => 'This chirp belongs to someone else.',
    ]);

    $response = $this
        ->actingAs($otherUser)
        ->delete("/chirps/{$chirp->id}");

    $response->assertForbidden();
    $this->assertDatabaseHas('chirps', [
        'id' => $chirp->id,
    ]);
});
