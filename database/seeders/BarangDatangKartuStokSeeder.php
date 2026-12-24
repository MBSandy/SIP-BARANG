<?php

namespace Database\Seeders;

use App\Enums\JenisMutasiStok;
use App\Enums\TipeReferensiStok;
use App\Models\Barang;
use App\Models\BarangDatang;
use App\Models\DetailBarangDatang;
use App\Models\KartuStok;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class BarangDatangKartuStokSeeder extends Seeder
{
    /**
     * Seed historical demonstration data for Barang Datang and Kartu Stok.
     *
     * Note: Master barang stock values already reflect the historical balance shown
     * in the prototype, so this seeder deliberately does NOT modify barangs.stok.
     * Historical Distribusi rows intentionally use id_referensi = null until a
     * real distribusi transaction record exists.
     */
    public function run(): void
    {
        $supplier = Supplier::query()->where('kode', 'SUP-001')->first();
        $petugas = User::query()->where('email', 'aset@sipbarang.local')->first();
        $barangA4 = Barang::query()->where('kode', 'BRG-001')->first();
        $barangPulpen = Barang::query()->where('kode', 'BRG-002')->first();

        if (! $supplier || ! $petugas || ! $barangA4 || ! $barangPulpen) {
            return;
        }

        $barangDatang = BarangDatang::query()->updateOrCreate(
            ['nomor_transaksi' => 'BD-2026-006'],
            [
                'tanggal_masuk' => '2026-11-20',
                'supplier_id' => $supplier->id,
                'nomor_dokumen' => 'INV-006',
                'petugas_id' => $petugas->id,
                'catatan' => 'Penerimaan rutin',
                'status' => 'Diterima',
            ]
        );

        DetailBarangDatang::query()->updateOrCreate(
            [
                'barang_datang_id' => $barangDatang->id,
                'barang_id' => $barangA4->id,
            ],
            [
                'jumlah_diterima' => 50,
            ]
        );

        KartuStok::query()->updateOrCreate(
            [
                'id_barang' => $barangA4->id,
                'tipe_referensi' => TipeReferensiStok::BarangDatang->value,
                'id_referensi' => $barangDatang->id,
            ],
            [
                'waktu' => '2026-11-20 09:15:00',
                'jenis' => JenisMutasiStok::Masuk->value,
                'jumlah' => 50,
                'saldo_setelah' => 120,
                'id_pengguna' => $petugas->id,
            ]
        );

        KartuStok::query()->updateOrCreate(
            [
                'id_barang' => $barangPulpen->id,
                'waktu' => '2026-11-19 14:00:00',
                'jenis' => JenisMutasiStok::Keluar->value,
                'tipe_referensi' => TipeReferensiStok::Distribusi->value,
                'id_referensi' => null,
            ],
            [
                'jumlah' => 20,
                'saldo_setelah' => 240,
                'id_pengguna' => $petugas->id,
            ]
        );
    }
}
