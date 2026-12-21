<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model untuk unit barang (barang fisik dari suatu produk)
class ProductUnit extends Model
{
    // Kolom yang boleh diisi sekaligus lewat create() atau update()
    protected $fillable = [
        'product_id',
        'serial_number',
        'condition',
        'status',
        'notes',
    ];

    // Relasi: setiap unit milik satu produk
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Relasi: satu unit bisa punya banyak riwayat maintenance
    public function maintenances(): HasMany
    {
        return $this->hasMany(Maintenance::class);
    }
}