<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutasiStok extends Model
{
    protected $fillable = ['barang_id', 'jenis', 'jumlah', 'tanggal', 'catatan'];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:3',
            'tanggal' => 'date',
        ];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }
}
