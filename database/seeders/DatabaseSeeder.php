<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Barang;
use App\Models\Bidang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Satuan;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $bidangs = [];
        foreach (['Sekretariat', 'Bidang Tata Ruang', 'Bidang Perumahan', 'Bidang Kawasan'] as $nama) {
            $bidangs[$nama] = Bidang::query()->firstOrCreate(['nama' => $nama]);
        }

        $kategoris = [];
        foreach (['Kertas', 'Alat Tulis', 'Perlengkapan', 'Arsip'] as $nama) {
            $kategoris[$nama] = Kategori::query()->firstOrCreate(['nama' => $nama]);
        }

        $satuans = [];
        foreach (['Rim', 'Pcs', 'Botol'] as $nama) {
            $satuans[$nama] = Satuan::query()->firstOrCreate(['nama' => $nama]);
        }

        $lokasis = [];
        foreach (['Gudang Utama', 'Gudang ATK'] as $nama) {
            $lokasis[$nama] = Lokasi::query()->firstOrCreate(['nama' => $nama]);
        }

        Supplier::query()->updateOrCreate(
            ['kode' => 'SUP-001'],
            ['nama' => 'CV Sumber ATK', 'alamat' => 'Kediri', 'telepon' => '0354-000001']
        );
        Supplier::query()->updateOrCreate(
            ['kode' => 'SUP-002'],
            ['nama' => 'PT Mitra Niaga', 'alamat' => 'Kediri', 'telepon' => '0354-000002']
        );

        $barangRows = [
            ['kode' => 'BRG-001', 'nama' => 'Kertas A4 80 gsm', 'kategori' => 'Kertas', 'satuan' => 'Rim', 'lokasi' => 'Gudang Utama', 'stok' => 120, 'stok_minimum' => 20],
            ['kode' => 'BRG-002', 'nama' => 'Pulpen Hitam', 'kategori' => 'Alat Tulis', 'satuan' => 'Pcs', 'lokasi' => 'Gudang Utama', 'stok' => 240, 'stok_minimum' => 50],
            ['kode' => 'BRG-003', 'nama' => 'Tinta Printer 664', 'kategori' => 'Perlengkapan', 'satuan' => 'Botol', 'lokasi' => 'Gudang ATK', 'stok' => 18, 'stok_minimum' => 20],
            ['kode' => 'BRG-004', 'nama' => 'Map Folder', 'kategori' => 'Arsip', 'satuan' => 'Pcs', 'lokasi' => 'Gudang ATK', 'stok' => 35, 'stok_minimum' => 40],
        ];

        foreach ($barangRows as $row) {
            Barang::query()->updateOrCreate(
                ['kode' => $row['kode']],
                [
                    'nama' => $row['nama'],
                    'kategori_id' => $kategoris[$row['kategori']]->id,
                    'satuan_id' => $satuans[$row['satuan']]->id,
                    'lokasi_id' => $lokasis[$row['lokasi']]->id,
                    'stok' => $row['stok'],
                    'stok_minimum' => $row['stok_minimum'],
                    'is_active' => true,
                ]
            );
        }

        User::query()->updateOrCreate(
            ['email' => 'aset@sipbarang.local'],
            [
                'name' => 'Andi Pratama',
                'nip' => '19800101',
                'role' => UserRole::BagianAset,
                'bidang_id' => null,
                'is_active' => true,
                'password' => 'password',
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'tata-ruang@sipbarang.local'],
            [
                'name' => 'Sinta Lestari',
                'nip' => '19820202',
                'role' => UserRole::AdminBidang,
                'bidang_id' => $bidangs['Bidang Tata Ruang']->id,
                'is_active' => true,
                'password' => 'password',
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'kepala@sipbarang.local'],
            [
                'name' => 'Kepala Bagian Aset',
                'nip' => '19750101',
                'role' => UserRole::KepalaBagianAset,
                'bidang_id' => null,
                'is_active' => true,
                'password' => 'password',
            ]
        );

        $this->call(BarangDatangKartuStokSeeder::class);
    }
}
