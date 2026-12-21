<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model untuk data perawatan/kerusakan unit
class Maintenance extends Model
{
    // Nama tabel ditulis manual karena bawaan Laravel akan mencari "maintenances"
    protected $table = 'maintenance';

    // Kolom yang boleh diisi sekaligus lewat create() atau update()
    protected $fillable = [
        'product_unit_id',
        'reported_by',
        'issue',
        'maintenance_cost',
        'start_date',
        'end_date',
        'status',
        'notes',
    ];

    // Ubah otomatis kolom tanggal menjadi objek tanggal (Carbon)
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // Relasi: setiap data maintenance milik satu unit
    public function unit(): BelongsTo
    {
        return $this->belongsTo(ProductUnit::class, 'product_unit_id');
    }

    // Relasi: user yang melaporkan kerusakan
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}