<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable([
    'nomor_transaksi',
    'tanggal_masuk',
    'supplier_id',
    'nomor_dokumen',
    'petugas_id',
    'catatan',
    'status',
])]
class BarangDatang extends Model
{
    protected $table = 'barang_datang';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailBarangDatang::class, 'barang_datang_id');
    }

    public function kartuStok(): MorphMany
    {
        return $this->morphMany(KartuStok::class, 'referensi', 'tipe_referensi', 'id_referensi');
    }

    /**
     * Generate the next automatic transaction number using pattern BD-TAHUN-NOMOR.
     */
    public static function generateNextNomorTransaksi(?int $year = null): string
    {
        $targetYear = $year ?? now()->year;
        $prefix = "BD-{$targetYear}-";

        $existingNumbers = static::query()
            ->where('nomor_transaksi', 'like', "{$prefix}%")
            ->pluck('nomor_transaksi');

        $maxSequence = 0;

        foreach ($existingNumbers as $nomor) {
            $suffix = substr((string) $nomor, strlen($prefix));
            if (ctype_digit($suffix)) {
                $sequence = (int) $suffix;
                if ($sequence > $maxSequence) {
                    $maxSequence = $sequence;
                }
            }
        }

        return $prefix . str_pad((string) ($maxSequence + 1), 3, '0', STR_PAD_LEFT);
    }
}
