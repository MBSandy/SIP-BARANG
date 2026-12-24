<?php

use App\Enums\JenisMutasiStok;
use App\Enums\TipeReferensiStok;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('kartu_stok', 'tipe_referensi') || ! Schema::hasColumn('kartu_stok', 'id_referensi')) {
            Schema::table('kartu_stok', function (Blueprint $table) {
                if (! Schema::hasColumn('kartu_stok', 'tipe_referensi')) {
                    $table->string('tipe_referensi', 30)->nullable()->after('saldo_setelah');
                }
                if (! Schema::hasColumn('kartu_stok', 'id_referensi')) {
                    $table->unsignedBigInteger('id_referensi')->nullable()->after('tipe_referensi');
                }
            });
        }

        // Backfill existing rows safely before dropping old reference columns.
        if (Schema::hasColumn('kartu_stok', 'barang_datang_id') || Schema::hasColumn('kartu_stok', 'referensi')) {
            $idColumn = Schema::hasColumn('kartu_stok', 'id') ? 'id' : 'id_kartu';
            $existingRows = DB::table('kartu_stok')->get();

            foreach ($existingRows as $row) {
                $rowId = $row->{$idColumn};

                if ($row->tipe_referensi !== null) {
                    continue;
                }

                if (property_exists($row, 'barang_datang_id') && $row->barang_datang_id !== null) {
                    DB::table('kartu_stok')
                        ->where($idColumn, $rowId)
                        ->update([
                            'tipe_referensi' => TipeReferensiStok::BarangDatang->value,
                            'id_referensi' => $row->barang_datang_id,
                        ]);

                    continue;
                }

                if (
                    $row->jenis === JenisMutasiStok::Masuk->value
                    && property_exists($row, 'referensi')
                    && is_string($row->referensi)
                ) {
                    $matchedId = DB::table('barang_datang')
                        ->where('nomor_transaksi', $row->referensi)
                        ->value('id');

                    DB::table('kartu_stok')
                        ->where($idColumn, $rowId)
                        ->update([
                            'tipe_referensi' => TipeReferensiStok::BarangDatang->value,
                            'id_referensi' => $matchedId,
                        ]);

                    continue;
                }

                // Do not fabricate an ID for historical Distribusi records that have no source table/row yet.
                DB::table('kartu_stok')
                    ->where($idColumn, $rowId)
                    ->update([
                        'tipe_referensi' => $row->jenis === JenisMutasiStok::Keluar->value
                            ? TipeReferensiStok::Distribusi->value
                            : TipeReferensiStok::BarangDatang->value,
                        'id_referensi' => null,
                    ]);
            }
        }

        $foreignKeys = collect(Schema::getForeignKeys('kartu_stok'))->pluck('name')->all();
        $indexes = collect(Schema::getIndexes('kartu_stok'))->pluck('name')->all();

        Schema::table('kartu_stok', function (Blueprint $table) use ($foreignKeys, $indexes) {
            foreach ([
                'kartu_stok_barang_datang_id_foreign',
                'kartu_stok_barang_id_foreign',
                'kartu_stok_user_id_foreign',
            ] as $fkName) {
                if (in_array($fkName, $foreignKeys, true)) {
                    $table->dropForeign($fkName);
                }
            }

            foreach ([
                'kartu_stok_barang_id_waktu_index',
                'kartu_stok_referensi_index',
                'kartu_stok_barang_datang_id_foreign',
                'kartu_stok_user_id_foreign',
            ] as $indexName) {
                if (in_array($indexName, $indexes, true)) {
                    $table->dropIndex($indexName);
                }
            }
        });

        Schema::table('kartu_stok', function (Blueprint $table) {
            if (Schema::hasColumn('kartu_stok', 'id')) {
                $table->renameColumn('id', 'id_kartu');
            }
            if (Schema::hasColumn('kartu_stok', 'barang_id')) {
                $table->renameColumn('barang_id', 'id_barang');
            }
            if (Schema::hasColumn('kartu_stok', 'user_id')) {
                $table->renameColumn('user_id', 'id_pengguna');
            }
        });

        Schema::table('kartu_stok', function (Blueprint $table) {
            $table->string('tipe_referensi', 30)->nullable(false)->change();

            $columnsToDrop = array_values(array_filter(
                ['referensi', 'barang_datang_id', 'keterangan'],
                static fn (string $column): bool => Schema::hasColumn('kartu_stok', $column)
            ));
            if ($columnsToDrop !== []) {
                $table->dropColumn($columnsToDrop);
            }
        });

        $updatedForeignKeys = collect(Schema::getForeignKeys('kartu_stok'))->pluck('name')->all();
        $updatedIndexes = collect(Schema::getIndexes('kartu_stok'))->pluck('name')->all();

        Schema::table('kartu_stok', function (Blueprint $table) use ($updatedForeignKeys, $updatedIndexes) {
            if (! in_array('kartu_stok_id_barang_foreign', $updatedForeignKeys, true)) {
                $table->foreign('id_barang')->references('id')->on('barangs')->restrictOnDelete();
            }
            if (! in_array('kartu_stok_id_pengguna_foreign', $updatedForeignKeys, true)) {
                $table->foreign('id_pengguna')->references('id')->on('users')->restrictOnDelete();
            }
            if (! in_array('kartu_stok_id_barang_waktu_index', $updatedIndexes, true)) {
                $table->index(['id_barang', 'waktu']);
            }
            if (! in_array('kartu_stok_tipe_referensi_id_referensi_index', $updatedIndexes, true)) {
                $table->index(['tipe_referensi', 'id_referensi']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kartu_stok', function (Blueprint $table) {
            if (! Schema::hasColumn('kartu_stok', 'referensi')) {
                $table->string('referensi', 50)->nullable()->after('saldo_setelah');
            }
            if (! Schema::hasColumn('kartu_stok', 'barang_datang_id')) {
                $table->unsignedBigInteger('barang_datang_id')->nullable()->after('id_pengguna');
            }
            if (! Schema::hasColumn('kartu_stok', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('barang_datang_id');
            }
        });

        $existingRows = DB::table('kartu_stok')->get();
        foreach ($existingRows as $row) {
            $referensiText = $row->tipe_referensi;
            $barangDatangId = null;

            if ($row->tipe_referensi === TipeReferensiStok::BarangDatang->value && $row->id_referensi !== null) {
                $barangDatang = DB::table('barang_datang')
                    ->where('id', $row->id_referensi)
                    ->first(['id', 'nomor_transaksi']);

                if ($barangDatang !== null) {
                    $barangDatangId = $barangDatang->id;
                    $referensiText = $barangDatang->nomor_transaksi;
                }
            }

            DB::table('kartu_stok')
                ->where('id_kartu', $row->id_kartu)
                ->update([
                    'referensi' => $referensiText,
                    'barang_datang_id' => $barangDatangId,
                ]);
        }

        $foreignKeys = collect(Schema::getForeignKeys('kartu_stok'))->pluck('name')->all();
        $indexes = collect(Schema::getIndexes('kartu_stok'))->pluck('name')->all();

        Schema::table('kartu_stok', function (Blueprint $table) use ($foreignKeys, $indexes) {
            foreach (['kartu_stok_id_barang_foreign', 'kartu_stok_id_pengguna_foreign'] as $fkName) {
                if (in_array($fkName, $foreignKeys, true)) {
                    $table->dropForeign($fkName);
                }
            }

            foreach ([
                'kartu_stok_id_barang_waktu_index',
                'kartu_stok_tipe_referensi_id_referensi_index',
                'kartu_stok_id_barang_foreign',
                'kartu_stok_id_pengguna_foreign',
            ] as $indexName) {
                if (in_array($indexName, $indexes, true)) {
                    $table->dropIndex($indexName);
                }
            }
        });

        Schema::table('kartu_stok', function (Blueprint $table) {
            if (Schema::hasColumn('kartu_stok', 'id_kartu')) {
                $table->renameColumn('id_kartu', 'id');
            }
            if (Schema::hasColumn('kartu_stok', 'id_barang')) {
                $table->renameColumn('id_barang', 'barang_id');
            }
            if (Schema::hasColumn('kartu_stok', 'id_pengguna')) {
                $table->renameColumn('id_pengguna', 'user_id');
            }
        });

        Schema::table('kartu_stok', function (Blueprint $table) {
            $table->string('referensi', 50)->nullable(false)->change();
            $table->dropColumn(['tipe_referensi', 'id_referensi']);

            $table->foreign('barang_id')->references('id')->on('barangs')->restrictOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
            $table->foreign('barang_datang_id')->references('id')->on('barang_datang')->nullOnDelete();

            $table->index(['barang_id', 'waktu']);
            $table->index(['referensi']);
        });
    }
};
