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

    /**
     * Color variants available for equipment with multiple color photos in public/images.
     *
     * @return array<int, array{nama: string, hex: string, gambar: string}>
     */
    public function varianWarna(): array
    {
        $nama = strtolower($this->nama_alat ?? '');
        $candidates = [];

        if (str_contains($nama, 'carrier')) {
            $candidates = [
                ['nama' => 'Kuning', 'hex' => '#BDB74E', 'path' => 'images/alat/carrier-kuning.jpg'],
                ['nama' => 'Hitam', 'hex' => '#1F2937', 'path' => 'images/alat/carrier-hitam.jpg'],
                ['nama' => 'Tosca', 'hex' => '#497B90', 'path' => 'images/alat/carrier-tosca.jpg'],
                ['nama' => 'Dark Tosca', 'hex' => '#2E6075', 'path' => 'images/alat/carrier-dark-tosca.jpg'],
            ];
        } elseif (str_contains($nama, 'tenda') && ! str_contains($nama, 'lampu')) {
            $candidates = [
                ['nama' => 'Hijau Olive', 'hex' => '#5C6450', 'path' => 'images/alat/tenda-olive.jpg'],
                ['nama' => 'Putih Abu', 'hex' => '#D1D5DB', 'path' => 'images/alat/tenda-putih.png'],
                ['nama' => 'Oranye Biru', 'hex' => '#F97316', 'path' => 'images/alat/tenda-oranye.jpg'],
            ];
        } elseif (str_contains($nama, 'sepatu') || str_contains($nama, 'bourderis')) {
            $candidates = [
                ['nama' => 'Khaky', 'hex' => '#A6835D', 'path' => 'images/alat/sepatu-khaky.jpg'],
                ['nama' => 'Brown', 'hex' => '#5E453B', 'path' => 'images/alat/sepatu-brown.jpg'],
                ['nama' => 'Grey', 'hex' => '#4B5563', 'path' => 'images/alat/sepatu-grey.jpg'],
            ];
        } elseif (str_contains($nama, 'tracking') || str_contains($nama, 'trekking') || str_contains($nama, 'pole')) {
            $candidates = [
                ['nama' => 'Kuning Biru', 'hex' => '#C9D934', 'path' => 'images/alat/tracking-kuning.png'],
                ['nama' => 'Hitam', 'hex' => '#1F2937', 'path' => 'images/alat/tracking-hitam.png'],
                ['nama' => 'Abu Merah', 'hex' => '#64748B', 'path' => 'images/alat/tracking-abu.jpg'],
            ];
        } elseif (str_contains($nama, 'jaket') || str_contains($nama, 'gorpcore')) {
            $candidates = [
                ['nama' => 'Hitam', 'hex' => '#1F2937', 'path' => 'images/alat/jaket-hitam.jpg'],
                ['nama' => 'Navy', 'hex' => '#1E3A5F', 'path' => 'images/alat/jaket-navy.jpg'],
                ['nama' => 'Tosca', 'hex' => '#0D748B', 'path' => 'images/alat/jaket-tosca.jpg'],
                ['nama' => 'Olive Coklat', 'hex' => '#6B5B35', 'path' => 'images/alat/jaket-olive.jpg'],
                ['nama' => 'Abu Slate', 'hex' => '#334155', 'path' => 'images/alat/jaket-slate.jpg'],
            ];
        }

        $result = [];
        foreach ($candidates as $item) {
            if (is_file(public_path($item['path']))) {
                $result[] = [
                    'nama' => $item['nama'],
                    'hex' => $item['hex'],
                    'gambar' => asset($item['path']),
                ];
            }
        }

        return $result;
    }

    public function isStudioPhoto(): bool
    {
        $nama = strtolower($this->nama_alat ?? '');

        return str_contains($nama, 'carrier')
            || str_contains($nama, 'daypack')
            || str_contains($nama, 'sepatu')
            || str_contains($nama, 'bourderis')
            || str_contains($nama, 'tracking')
            || str_contains($nama, 'trekking')
            || str_contains($nama, 'pole')
            || str_contains($nama, 'jaket')
            || str_contains($nama, 'gorpcore')
            || (str_contains($nama, 'tenda') && ! str_contains($nama, 'lampu'));
    }

    public function hasSpecSheet(): bool
    {
        $nama = strtolower($this->nama_alat ?? '');

        return str_contains($nama, 'carrier')
            || str_contains($nama, 'sepatu')
            || str_contains($nama, 'bourderis');
    }

    public function gambarUrl(?string $warna = null): string
    {
        if ($warna !== null) {
            foreach ($this->varianWarna() as $varian) {
                if (strcasecmp($varian['nama'], $warna) === 0) {
                    return $varian['gambar'];
                }
            }
        }

        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $custom = "images/alat/{$this->id_alat}.{$ext}";
            if (is_file(public_path($custom))) {
                return asset($custom);
            }
        }

        $varian = $this->varianWarna();
        if (! empty($varian)) {
            return $varian[0]['gambar'];
        }

        $nama = strtolower($this->nama_alat ?? '');
        $keywordMap = [
            'flysheet' => 'images/alat/flysheet.jpg',
            'hammock' => 'images/alat/hammock.jpg',
            'daypack' => 'images/alat/daypack.jpg',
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
