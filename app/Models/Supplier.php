<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $fillable = [
        'nama',
        'email',
        'telepon',
        'alamat',
        'kota',
        'kode_pos',
        'catatan',
    ];

    /**
     * Get the barangs for the Supplier
     */
    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class);
    }
}
