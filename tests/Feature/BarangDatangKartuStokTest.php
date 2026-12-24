<?php

use App\Enums\JenisMutasiStok;
use App\Enums\TipeReferensiStok;
use App\Models\Barang;
use App\Models\BarangDatang;
use App\Models\DetailBarangDatang;
use App\Models\KartuStok;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->asetUser = User::query()->where('email', 'aset@sipbarang.local')->firstOrFail();
    $this->adminBidangUser = User::query()->where('email', 'tata-ruang@sipbarang.local')->firstOrFail();
    $this->kepalaUser = User::query()->where('email', 'kepala@sipbarang.local')->firstOrFail();
});

test('kartu stok schema matches erd specification', function () {
    $columns = Schema::getColumnListing('kartu_stok');

    expect($columns)->toContain(
        'id_kartu',
        'id_barang',
        'waktu',
        'jenis',
        'jumlah',
        'saldo_setelah',
        'tipe_referensi',
        'id_referensi',
        'id_pengguna',
        'created_at',
        'updated_at',
    );

    expect($columns)->not->toContain('id', 'barang_id', 'user_id', 'barang_datang_id', 'referensi', 'keterangan');
});

test('guests are redirected from barang datang and kartu stok', function () {
    $this->get(route('barang-datang.index'))->assertRedirect(route('login'));
    $this->post(route('barang-datang.store'), [])->assertRedirect(route('login'));
    $this->get(route('kartu-stok.index'))->assertRedirect(route('login'));
});

test('unauthorized roles cannot access barang datang or kartu stok', function () {
    foreach ([$this->adminBidangUser, $this->kepalaUser] as $user) {
        $this->actingAs($user);

        $this->get(route('barang-datang.index'))->assertForbidden();
        $this->post(route('barang-datang.store'), [])->assertForbidden();
        $this->get(route('kartu-stok.index'))->assertForbidden();
    }
});

test('seeded demo data matches erd without altering master stock or fabricating distribusi id', function () {
    $brg1 = Barang::query()->where('kode', 'BRG-001')->firstOrFail();
    $brg2 = Barang::query()->where('kode', 'BRG-002')->firstOrFail();
    $barangDatang = BarangDatang::query()->where('nomor_transaksi', 'BD-2026-006')->firstOrFail();

    expect($brg1->stok)->toBe(120);
    expect($brg2->stok)->toBe(240);

    $masuk = KartuStok::query()
        ->where('tipe_referensi', TipeReferensiStok::BarangDatang->value)
        ->firstOrFail();
    expect($masuk->id_barang)->toBe($brg1->id);
    expect($masuk->id_referensi)->toBe($barangDatang->id);
    expect($masuk->id_pengguna)->toBe($this->asetUser->id);
    expect($masuk->referensi)->toBeInstanceOf(BarangDatang::class);
    expect($masuk->referensi->nomor_transaksi)->toBe('BD-2026-006');
    expect($barangDatang->kartuStok()->count())->toBe(1);

    $keluar = KartuStok::query()
        ->where('tipe_referensi', TipeReferensiStok::Distribusi->value)
        ->firstOrFail();
    expect($keluar->id_barang)->toBe($brg2->id);
    expect($keluar->id_referensi)->toBeNull();
    expect($keluar->id_pengguna)->toBe($this->asetUser->id);

    // Re-running seeder must remain idempotent and keep stock untouched
    $this->seed(DatabaseSeeder::class);

    expect(BarangDatang::query()->count())->toBe(1);
    expect(DetailBarangDatang::query()->count())->toBe(1);
    expect(KartuStok::query()->count())->toBe(2);
    expect($brg1->fresh()->stok)->toBe(120);
    expect($brg2->fresh()->stok)->toBe(240);
});

test('barang datang page displays seeded record and dropdown options', function () {
    $this->actingAs($this->asetUser)
        ->get(route('barang-datang.index'))
        ->assertOk()
        ->assertSee('Barang Datang')
        ->assertSee('Riwayat Penerimaan')
        ->assertSee('+ Catat Barang Datang')
        ->assertSee('BD-2026-006')
        ->assertSee('2026-11-20')
        ->assertSee('CV Sumber ATK')
        ->assertSee('INV-006')
        ->assertSee('Andi Pratama')
        ->assertSee('Kertas A4 80 gsm × 50')
        ->assertSee('Diterima')
        ->assertSee('BRG-001 — Kertas A4 80 gsm')
        ->assertSee('BD-2026-007');
});

test('recording barang datang saves detail updates stock and logs kartu stok using erd columns', function () {
    $supplier = Supplier::query()->where('kode', 'SUP-002')->firstOrFail();
    $barang = Barang::query()->where('kode', 'BRG-001')->firstOrFail();
    $initialStock = $barang->stok;

    $response = $this->actingAs($this->asetUser)
        ->post(route('barang-datang.store'), [
            'nomor_transaksi' => 'BD-2026-007',
            'tanggal_masuk' => '2026-12-24',
            'supplier_id' => $supplier->id,
            'nomor_dokumen' => 'INV-007',
            'barang_id' => $barang->id,
            'jumlah_diterima' => 30,
            'catatan' => 'Pengadaan akhir tahun',
        ]);

    $response->assertRedirect(route('barang-datang.index'))
        ->assertSessionHas('success');

    $transaksi = BarangDatang::query()->where('nomor_transaksi', 'BD-2026-007')->firstOrFail();
    expect($transaksi->supplier_id)->toBe($supplier->id);
    expect($transaksi->petugas_id)->toBe($this->asetUser->id);
    expect($transaksi->nomor_dokumen)->toBe('INV-007');
    expect($transaksi->status)->toBe('Diterima');
    expect($transaksi->catatan)->toBe('Pengadaan akhir tahun');

    $detail = DetailBarangDatang::query()->where('barang_datang_id', $transaksi->id)->firstOrFail();
    expect($detail->barang_id)->toBe($barang->id);
    expect($detail->jumlah_diterima)->toBe(30);

    expect($barang->fresh()->stok)->toBe($initialStock + 30);

    $kartu = KartuStok::query()
        ->where('tipe_referensi', TipeReferensiStok::BarangDatang->value)
        ->where('id_referensi', $transaksi->id)
        ->firstOrFail();
    expect($kartu->id_kartu)->toBeInt();
    expect($kartu->id_barang)->toBe($barang->id);
    expect($kartu->jenis)->toBe(JenisMutasiStok::Masuk);
    expect($kartu->jumlah)->toBe(30);
    expect($kartu->saldo_setelah)->toBe($initialStock + 30);
    expect($kartu->id_pengguna)->toBe($this->asetUser->id);

    // Refreshing page must not add stock again
    $this->actingAs($this->asetUser)->get(route('barang-datang.index'))->assertOk();
    expect($barang->fresh()->stok)->toBe($initialStock + 30);

    // Duplicate resubmission must be rejected without modifying stock
    $this->actingAs($this->asetUser)
        ->post(route('barang-datang.store'), [
            'nomor_transaksi' => 'BD-2026-007',
            'tanggal_masuk' => '2026-12-24',
            'supplier_id' => $supplier->id,
            'nomor_dokumen' => 'INV-007',
            'barang_id' => $barang->id,
            'jumlah_diterima' => 30,
        ])
        ->assertSessionHasErrors(['nomor_transaksi'], null, 'createBarangDatang');

    expect($barang->fresh()->stok)->toBe($initialStock + 30);
    expect(BarangDatang::query()->where('nomor_transaksi', 'BD-2026-007')->count())->toBe(1);
});

test('catat mutasi helper supports atomic distribusi keluar and rejects insufficient stock', function () {
    $barang = Barang::query()->where('kode', 'BRG-003')->firstOrFail();
    $initialStock = $barang->stok; // 18

    $result = KartuStok::catatMutasi(
        idBarang: $barang->id,
        jenis: JenisMutasiStok::Keluar,
        jumlah: 5,
        tipeReferensi: TipeReferensiStok::Distribusi,
        idReferensi: 99,
        idPengguna: $this->asetUser->id,
    );

    expect($result['saldo_setelah'])->toBe($initialStock - 5);
    expect($barang->fresh()->stok)->toBe($initialStock - 5);
    expect($result['kartu_stok']->tipe_referensi)->toBe(TipeReferensiStok::Distribusi);
    expect($result['kartu_stok']->id_referensi)->toBe(99);
    expect($result['kartu_stok']->jenis)->toBe(JenisMutasiStok::Keluar);
    expect($result['kartu_stok']->id_pengguna)->toBe($this->asetUser->id);

    $countBefore = KartuStok::query()->count();

    expect(fn () => KartuStok::catatMutasi(
        idBarang: $barang->id,
        jenis: JenisMutasiStok::Keluar,
        jumlah: 999,
        tipeReferensi: TipeReferensiStok::Distribusi,
        idReferensi: 100,
        idPengguna: $this->asetUser->id,
    ))->toThrow(DomainException::class);

    expect($barang->fresh()->stok)->toBe($initialStock - 5);
    expect(KartuStok::query()->count())->toBe($countBefore);
});

test('recording barang datang rejects empty zero and negative quantities', function () {
    $supplier = Supplier::query()->where('kode', 'SUP-001')->firstOrFail();
    $barang = Barang::query()->where('kode', 'BRG-002')->firstOrFail();
    $initialStock = $barang->stok;
    $initialKartuCount = KartuStok::query()->count();

    foreach (['', 0, -5] as $invalidQty) {
        $this->actingAs($this->asetUser)
            ->post(route('barang-datang.store'), [
                'nomor_transaksi' => 'BD-2026-008',
                'tanggal_masuk' => '2026-12-24',
                'supplier_id' => $supplier->id,
                'nomor_dokumen' => 'INV-008',
                'barang_id' => $barang->id,
                'jumlah_diterima' => $invalidQty,
            ])
            ->assertSessionHasErrors(['jumlah_diterima'], null, 'createBarangDatang');
    }

    expect($barang->fresh()->stok)->toBe($initialStock);
    expect(BarangDatang::query()->where('nomor_transaksi', 'BD-2026-008')->exists())->toBeFalse();
    expect(KartuStok::query()->count())->toBe($initialKartuCount);
});

test('recording barang datang allows empty catatan', function () {
    $supplier = Supplier::query()->where('kode', 'SUP-001')->firstOrFail();
    $barang = Barang::query()->where('kode', 'BRG-003')->firstOrFail();

    $this->actingAs($this->asetUser)
        ->post(route('barang-datang.store'), [
            'nomor_transaksi' => 'BD-2026-009',
            'tanggal_masuk' => '2026-12-24',
            'supplier_id' => $supplier->id,
            'nomor_dokumen' => 'INV-009',
            'barang_id' => $barang->id,
            'jumlah_diterima' => 5,
            'catatan' => '',
        ])
        ->assertRedirect(route('barang-datang.index'))
        ->assertSessionHas('success');

    $transaksi = BarangDatang::query()->where('nomor_transaksi', 'BD-2026-009')->firstOrFail();
    expect($transaksi->catatan)->toBeNull();
    expect($barang->fresh()->stok)->toBe(23);
});

test('kartu stok displays masuk and keluar mutations ordered newest first with filters search and pagination', function () {
    $this->actingAs($this->asetUser)
        ->get(route('kartu-stok.index'))
        ->assertOk()
        ->assertSee('Kartu Stok')
        ->assertSee('Riwayat Kartu Stok')
        ->assertSeeInOrder(['BD-2026-006', 'Distribusi'])
        ->assertSee('2026-11-20 09:15')
        ->assertSee('2026-11-19 14:00')
        ->assertSee('+50')
        ->assertSee('−20')
        ->assertSee('120')
        ->assertSee('240')
        ->assertSee('Andi Pratama');

    // Search by Barang Datang transaction number resolved via polymorphic reference
    $this->actingAs($this->asetUser)
        ->get(route('kartu-stok.index', ['q' => 'BD-2026-006']))
        ->assertOk()
        ->assertSee('BD-2026-006')
        ->assertDontSee('−20');

    // Filter by jenis Masuk
    $this->actingAs($this->asetUser)
        ->get(route('kartu-stok.index', ['jenis' => 'Masuk']))
        ->assertOk()
        ->assertSee('BD-2026-006')
        ->assertDontSee('−20');

    // Filter by jenis Keluar
    $this->actingAs($this->asetUser)
        ->get(route('kartu-stok.index', ['jenis' => 'Keluar']))
        ->assertOk()
        ->assertSee('−20')
        ->assertDontSee('BD-2026-006');

    // Pagination when records exceed 15
    $barang = Barang::query()->where('kode', 'BRG-001')->firstOrFail();
    for ($i = 1; $i <= 16; $i++) {
        KartuStok::query()->create([
            'id_barang' => $barang->id,
            'waktu' => now()->subMinutes($i),
            'jenis' => JenisMutasiStok::Masuk,
            'jumlah' => 1,
            'saldo_setelah' => 120 + $i,
            'tipe_referensi' => TipeReferensiStok::BarangDatang,
            'id_referensi' => null,
            'id_pengguna' => $this->asetUser->id,
        ]);
    }

    $this->actingAs($this->asetUser)
        ->get(route('kartu-stok.index'))
        ->assertOk()
        ->assertSee('page=2', false);
});
