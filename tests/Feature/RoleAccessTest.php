<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected from protected routes', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->get(route('barang.index'))->assertRedirect(route('login'));
});

test('bagian aset can access master data routes and is forbidden from role-specific routes', function () {
    $user = User::factory()->create([
        'role' => UserRole::BagianAset,
        'is_active' => true,
    ]);

    $this->actingAs($user);

    $this->get(route('dashboard'))->assertOk();
    $this->get(route('barang.index'))->assertOk();
    $this->get(route('referensi.index'))->assertOk();
    $this->get(route('supplier.index'))->assertOk();
    $this->get(route('stok.index'))->assertOk();
    $this->get(route('pengguna.index'))->assertOk();

    $this->get(route('katalog.index'))->assertForbidden();
    $this->get(route('monitoring.index'))->assertForbidden();
});

test('admin bidang can only access dashboard and katalog', function () {
    $user = User::factory()->create([
        'role' => UserRole::AdminBidang,
        'is_active' => true,
    ]);

    $this->actingAs($user);

    $this->get(route('dashboard'))->assertOk();
    $this->get(route('katalog.index'))->assertOk();

    $this->get(route('barang.index'))->assertForbidden();
    $this->get(route('referensi.index'))->assertForbidden();
    $this->get(route('supplier.index'))->assertForbidden();
    $this->get(route('stok.index'))->assertForbidden();
    $this->get(route('pengguna.index'))->assertForbidden();
    $this->get(route('monitoring.index'))->assertForbidden();
});

test('kepala bagian aset can only access dashboard and monitoring', function () {
    $user = User::factory()->create([
        'role' => UserRole::KepalaBagianAset,
        'is_active' => true,
    ]);

    $this->actingAs($user);

    $this->get(route('dashboard'))->assertOk();
    $this->get(route('monitoring.index'))->assertOk();

    $this->get(route('barang.index'))->assertForbidden();
    $this->get(route('referensi.index'))->assertForbidden();
    $this->get(route('supplier.index'))->assertForbidden();
    $this->get(route('stok.index'))->assertForbidden();
    $this->get(route('pengguna.index'))->assertForbidden();
    $this->get(route('katalog.index'))->assertForbidden();
});
