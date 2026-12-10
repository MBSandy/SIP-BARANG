<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('home redirects guests to login', function () {
    $this->get('/')->assertRedirect(route('login'));
});

test('home redirects authenticated users to dashboard', function () {
    $user = User::factory()->create([
        'role' => UserRole::BagianAset,
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->get('/')
        ->assertRedirect(route('dashboard'));
});
