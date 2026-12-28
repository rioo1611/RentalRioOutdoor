<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AlatOutdoor extends Model
{
    protected $table = 'alat_outdoor';
    protected $primaryKey = 'id_alat';
    public $timestamps = false;

    protected $fillable = [
        'id_kategori',
        'nama_alat',
        'harga_per_hari',
        'stok',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'id_kategori' => 'integer',
            'harga_per_hari' => 'integer',
            'stok' => 'integer',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function detailPenyewaan(): HasMany
    {
        return $this->hasMany(DetailPenyewaan::class, 'id_alat', 'id_alat');
    }

    public function isAvailable(): bool
    {
        return $this->stok > 0 && $this->status === 'Tersedia';
    }

    /**
     * Adjust stock by delta (+restore / -reserve) and keep status synchronized.
     */
    public function adjustStock(int $delta): void
    {
        $newStock = max(0, $this->stok + $delta);
        $this->stok = $newStock;

        if ($this->status !== 'Nonaktif') {
            $this->status = $newStock > 0 ? 'Tersedia' : 'Habis';
        }

        $this->save();
    }

    public function gambarUrl(): string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $custom = "images/alat/{$this->id_alat}.{$ext}";
            if (is_file(public_path($custom))) {
                return asset($custom);
            }
        }

        $nama = strtolower($this->nama_alat ?? '');
        $keywordMap = [
            'flysheet' => 'images/alat/flysheet.jpg',
            'hammock' => 'images/alat/hammock.jpg',
            'daypack' => 'images/alat/daypack.jpg',
            'ultralight' => 'images/alat/tenda-2p.jpg',
            '2p' => 'images/alat/tenda-2p.jpg',
        ];

        foreach ($keywordMap as $keyword => $path) {
            if (str_contains($nama, $keyword) && is_file(public_path($path))) {
                return asset($path);
            }
        }

        if ($this->relationLoaded('kategori') && $this->kategori) {
            return $this->kategori->gambarUrl();
        }

        $kategori = $this->kategori()->first();
        return $kategori ? $kategori->gambarUrl() : asset('images/hero-outdoor.jpg');
    }
}
