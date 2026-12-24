<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode', 'nama', 'alamat', 'telepon'])]
class Supplier extends Model
{
    public function barangDatang(): HasMany
    {
        return $this->hasMany(BarangDatang::class, 'supplier_id');
    }
}
