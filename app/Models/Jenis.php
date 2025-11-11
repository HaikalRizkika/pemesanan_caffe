<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jenis extends Model
{
    protected $fillable = [
        'nama',
    ];

    /**
     * Get the barangs for the Jenis
     */
    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class);
    }
}
