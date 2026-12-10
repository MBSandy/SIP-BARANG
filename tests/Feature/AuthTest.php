<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('login page renders successfully', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('SIP-BARANG');
});

test('active user can log in with email and password', function () {
    $user = User::factory()->create([
        'email' => 'aset@sipbarang.local',
        'password' => 'secret123',
        'role' => UserRole::BagianAset,
        'is_active' => true,
    ]);

    $this->post(route('login.store'), [
        'email' => 'aset@sipbarang.local',
        'password' => 'secret123',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('inactive user cannot log in', function () {
    User::factory()->create([
        'email' => 'nonaktif@sipbarang.local',
        'password' => 'secret123',
        'role' => UserRole::AdminBidang,
        'is_active' => false,
    ]);

    $this->post(route('login.store'), [
        'email' => 'nonaktif@sipbarang.local',
        'password' => 'secret123',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('authenticated user can log out', function () {
    $user = User::factory()->create([
        'role' => UserRole::BagianAset,
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
