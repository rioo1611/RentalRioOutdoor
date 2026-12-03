<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Penyewaan extends Model
{
    protected $table = 'penyewaan';
    protected $primaryKey = 'id_sewa';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'tgl_sewa',
        'tgl_kembali',
        'total_harga',
        'foto_ktp',
        'status_sewa',
    ];

    protected function casts(): array
    {
        return [
            'id_user' => 'integer',
            'tgl_sewa' => 'date',
            'tgl_kembali' => 'date',
            'total_harga' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function detailPenyewaan(): HasMany
    {
        return $this->hasMany(DetailPenyewaan::class, 'id_sewa', 'id_sewa');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'id_sewa', 'id_sewa');
    }

    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class, 'id_sewa', 'id_sewa');
    }

    public static function hitungDurasi(string $tglSewa, string $tglKembali): int
    {
        $start = Carbon::parse($tglSewa)->startOfDay();
        $end = Carbon::parse($tglKembali)->startOfDay();

        return max(1, (int) $start->diffInDays($end));
    }

    public function durasiHari(): int
    {
        return max(1, (int) $this->tgl_sewa->copy()->startOfDay()->diffInDays($this->tgl_kembali->copy()->startOfDay()));
    }

    public function tarifHarianTotal(): int
    {
        $durasi = $this->durasiHari();
        return (int) round($this->total_harga / $durasi);
    }

    /**
     * Restore stock for every rented item inside an active DB transaction.
     */
    public function restoreAllStock(): void
    {
        $this->loadMissing('detailPenyewaan');

        foreach ($this->detailPenyewaan as $detail) {
            $alat = AlatOutdoor::where('id_alat', $detail->id_alat)->lockForUpdate()->first();
            if ($alat) {
                $alat->adjustStock($detail->jumlah);
            }
        }
    }
}
