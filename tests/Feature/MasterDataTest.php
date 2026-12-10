<?php

use App\Enums\UserRole;
use App\Models\Barang;
use App\Models\Bidang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Satuan;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->asetUser = User::factory()->create([
        'role' => UserRole::BagianAset,
        'is_active' => true,
    ]);
});

test('bagian aset can create update and delete barang', function () {
    $kategori = Kategori::query()->create(['nama' => 'Kertas']);
    $satuan = Satuan::query()->create(['nama' => 'Rim']);
    $lokasi = Lokasi::query()->create(['nama' => 'Gudang Utama']);

    $this->actingAs($this->asetUser)
        ->post(route('barang.store'), [
            'kode' => 'BRG-100',
            'nama' => 'Kertas F4',
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'lokasi_id' => $lokasi->id,
            'stok_minimum' => 15,
            'is_active' => '1',
        ])
        ->assertRedirect(route('barang.index'));

    $barang = Barang::query()->where('kode', 'BRG-100')->firstOrFail();
    expect($barang->nama)->toBe('Kertas F4');
    expect($barang->stok)->toBe(0);

    $this->put(route('barang.update', $barang), [
        'kode' => 'BRG-100',
        'nama' => 'Kertas F4 70 gsm',
        'kategori_id' => $kategori->id,
        'satuan_id' => $satuan->id,
        'lokasi_id' => $lokasi->id,
        'stok_minimum' => 25,
        'is_active' => '1',
    ])->assertRedirect(route('barang.index'));

    expect($barang->fresh()->nama)->toBe('Kertas F4 70 gsm');
    expect($barang->fresh()->stok_minimum)->toBe(25);

    $this->delete(route('barang.destroy', $barang))
        ->assertRedirect(route('barang.index'));

    expect(Barang::query()->whereKey($barang->id)->exists())->toBeFalse();
});

test('bagian aset can manage referensi and cannot delete referenced kategori', function () {
    $this->actingAs($this->asetUser)
        ->post(route('referensi.store', 'kategori'), ['nama' => 'Elektronik'])
        ->assertRedirect(route('referensi.index'));

    $kategori = Kategori::query()->where('nama', 'Elektronik')->firstOrFail();
    $satuan = Satuan::query()->create(['nama' => 'Unit']);
    $lokasi = Lokasi::query()->create(['nama' => 'Gudang IT']);

    Barang::query()->create([
        'kode' => 'BRG-200',
        'nama' => 'Mouse',
        'kategori_id' => $kategori->id,
        'satuan_id' => $satuan->id,
        'lokasi_id' => $lokasi->id,
        'stok' => 5,
        'stok_minimum' => 2,
        'is_active' => true,
    ]);

    $this->delete(route('referensi.destroy', ['kategori', $kategori->id]))
        ->assertRedirect(route('referensi.index'))
        ->assertSessionHas('error');

    expect(Kategori::query()->whereKey($kategori->id)->exists())->toBeTrue();
});

test('bagian aset can create update and delete supplier', function () {
    $this->actingAs($this->asetUser)
        ->post(route('supplier.store'), [
            'kode' => 'SUP-010',
            'nama' => 'CV Jaya Abadi',
            'alamat' => 'Kediri',
            'telepon' => '0354-111222',
        ])
        ->assertRedirect(route('supplier.index'));

    $supplier = Supplier::query()->where('kode', 'SUP-010')->firstOrFail();

    $this->put(route('supplier.update', $supplier), [
        'kode' => 'SUP-010',
        'nama' => 'CV Jaya Abadi Sejahtera',
        'alamat' => 'Kota Kediri',
        'telepon' => '0354-111222',
    ])->assertRedirect(route('supplier.index'));

    expect($supplier->fresh()->nama)->toBe('CV Jaya Abadi Sejahtera');

    $this->delete(route('supplier.destroy', $supplier))
        ->assertRedirect(route('supplier.index'));

    expect(Supplier::query()->whereKey($supplier->id)->exists())->toBeFalse();
});

test('bagian aset can manage users and cannot delete own account', function () {
    $bidang = Bidang::query()->create(['nama' => 'Bidang Tata Ruang']);

    $this->actingAs($this->asetUser)
        ->post(route('pengguna.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@sipbarang.local',
            'nip' => '19900101',
            'role' => UserRole::AdminBidang->value,
            'bidang_id' => $bidang->id,
            'password' => 'password123',
            'is_active' => '1',
        ])
        ->assertRedirect(route('pengguna.index'));

    $created = User::query()->where('email', 'budi@sipbarang.local')->firstOrFail();
    expect($created->role)->toBe(UserRole::AdminBidang);

    $this->delete(route('pengguna.destroy', $this->asetUser))
        ->assertRedirect(route('pengguna.index'))
        ->assertSessionHas('error');

    $this->delete(route('pengguna.destroy', $created))
        ->assertRedirect(route('pengguna.index'))
        ->assertSessionHas('success');

    expect(User::query()->whereKey($created->id)->exists())->toBeFalse();
});
