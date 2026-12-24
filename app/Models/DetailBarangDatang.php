<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'barang_datang_id',
    'barang_id',
    'jumlah_diterima',
])]
class DetailBarangDatang extends Model
{
    protected $table = 'detail_barang_datang';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_diterima' => 'integer',
        ];
    }

    public function barangDatang(): BelongsTo
    {
        return $this->belongsTo(BarangDatang::class, 'barang_datang_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
