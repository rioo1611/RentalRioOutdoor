<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'id_kembali';
    public $timestamps = false;

    protected $fillable = [
        'id_sewa',
        'tgl_dikembalikan',
        'kondisi_alat',
        'denda',
    ];

    protected function casts(): array
    {
        return [
            'id_sewa' => 'integer',
            'tgl_dikembalikan' => 'date',
            'denda' => 'integer',
        ];
    }

    public function penyewaan(): BelongsTo
    {
        return $this->belongsTo(Penyewaan::class, 'id_sewa', 'id_sewa');
    }
}
