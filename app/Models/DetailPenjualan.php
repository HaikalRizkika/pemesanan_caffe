<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPenjualan extends Model
{
    protected $fillable = [
        'penjualan_id',
        'barang_id',
        'jumlah',
        'harga_satuan',
        'diskon_persen',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'harga_satuan' => 'decimal:2',
        'diskon_persen' => 'decimal:2',
    ];

    /**
     * Get the penjualan that owns the DetailPenjualan
     */
    public function penjualan(): BelongsTo
    {
        return $this->belongsTo(Penjualan::class);
    }

    /**
     * Get the barang that owns the DetailPenjualan
     */
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }
}
