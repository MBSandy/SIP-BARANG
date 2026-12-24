<?php

namespace App\Models;

use App\Enums\JenisMutasiStok;
use App\Enums\TipeReferensiStok;
use DateTimeInterface;
use DomainException;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

#[Fillable([
    'id_barang',
    'waktu',
    'jenis',
    'jumlah',
    'saldo_setelah',
    'tipe_referensi',
    'id_referensi',
    'id_pengguna',
])]
class KartuStok extends Model
{
    protected $table = 'kartu_stok';

    protected $primaryKey = 'id_kartu';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id_barang' => 'integer',
            'waktu' => 'datetime',
            'jenis' => JenisMutasiStok::class,
            'jumlah' => 'integer',
            'saldo_setelah' => 'integer',
            'tipe_referensi' => TipeReferensiStok::class,
            'id_referensi' => 'integer',
            'id_pengguna' => 'integer',
        ];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    public function referensi(): MorphTo
    {
        return $this->morphTo('referensi', 'tipe_referensi', 'id_referensi');
    }

    public function isMasuk(): bool
    {
        return $this->jenis === JenisMutasiStok::Masuk;
    }

    public function formattedJumlah(): string
    {
        $sign = $this->isMasuk() ? '+' : '−';

        return $sign . $this->jumlah;
    }

    public function tipeReferensiLabel(): string
    {
        if ($this->tipe_referensi instanceof TipeReferensiStok) {
            return $this->tipe_referensi->label();
        }

        return (string) $this->tipe_referensi;
    }

    /**
     * Atomically update master item stock and record a corresponding kartu_stok mutation.
     *
     * Can be reused by Barang Datang (Masuk) and Distribusi (Keluar) modules to guarantee
     * consistent stock balances under concurrent requests.
     *
     * @return array{barang: Barang, kartu_stok: self, saldo_setelah: int}
     */
    public static function catatMutasi(
        int $idBarang,
        JenisMutasiStok $jenis,
        int $jumlah,
        TipeReferensiStok $tipeReferensi,
        ?int $idReferensi,
        int $idPengguna,
        ?DateTimeInterface $waktu = null,
    ): array {
        if ($jumlah < 1) {
            throw new InvalidArgumentException('Jumlah mutasi stok harus lebih besar dari 0.');
        }

        return DB::transaction(function () use (
            $idBarang,
            $jenis,
            $jumlah,
            $tipeReferensi,
            $idReferensi,
            $idPengguna,
            $waktu,
        ): array {
            $barang = Barang::query()
                ->whereKey($idBarang)
                ->lockForUpdate()
                ->firstOrFail();

            if ($jenis === JenisMutasiStok::Keluar && $barang->stok < $jumlah) {
                throw new DomainException(
                    "Stok {$barang->nama} tidak mencukupi (tersedia: {$barang->stok}, dibutuhkan: {$jumlah})."
                );
            }

            $saldoSetelah = $jenis === JenisMutasiStok::Masuk
                ? $barang->stok + $jumlah
                : $barang->stok - $jumlah;

            $barang->update([
                'stok' => $saldoSetelah,
            ]);

            $kartuStok = self::query()->create([
                'id_barang' => $barang->id,
                'waktu' => $waktu ?? now(),
                'jenis' => $jenis,
                'jumlah' => $jumlah,
                'saldo_setelah' => $saldoSetelah,
                'tipe_referensi' => $tipeReferensi,
                'id_referensi' => $idReferensi,
                'id_pengguna' => $idPengguna,
            ]);

            return [
                'barang' => $barang,
                'kartu_stok' => $kartuStok,
                'saldo_setelah' => $saldoSetelah,
            ];
        });
    }
}
