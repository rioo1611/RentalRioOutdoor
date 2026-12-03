<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPenyewaan extends Model
{
    protected $table = 'detail_penyewaan';
    protected $primaryKey = 'id_detail';
    public $timestamps = false;

    protected $fillable = [
        'id_sewa',
        'id_alat',
        'jumlah',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'id_sewa' => 'integer',
            'id_alat' => 'integer',
            'jumlah' => 'integer',
            'subtotal' => 'integer',
        ];
    }

    public function penyewaan(): BelongsTo
    {
        return $this->belongsTo(Penyewaan::class, 'id_sewa', 'id_sewa');
    }

    public function alat(): BelongsTo
    {
        return $this->belongsTo(AlatOutdoor::class, 'id_alat', 'id_alat');
    }
}
