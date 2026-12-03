<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_bayar';
    public $timestamps = false;

    protected $fillable = [
        'id_sewa',
        'metode_bayar',
        'bukti_bayar',
        'status_bayar',
    ];

    protected function casts(): array
    {
        return [
            'id_sewa' => 'integer',
        ];
    }

    public function penyewaan(): BelongsTo
    {
        return $this->belongsTo(Penyewaan::class, 'id_sewa', 'id_sewa');
    }
}
