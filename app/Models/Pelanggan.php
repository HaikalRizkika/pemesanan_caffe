<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'email',
        'telepon',
        'alamat',
        'kota',
        'kode_pos',
        'catatan',
    ];

    /**
     * Get the penjualans for the Pelanggan
     */
    public function penjualans(): HasMany
    {
        return $this->hasMany(Penjualan::class);
    }
}
