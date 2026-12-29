<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id_kategori';
    public $timestamps = false;

    protected $fillable = [
        'nama_kategori',
    ];

    public function alatOutdoor(): HasMany
    {
        return $this->hasMany(AlatOutdoor::class, 'id_kategori', 'id_kategori');
    }

    public function gambarUrl(): string
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $custom = "images/kategori/{$this->id_kategori}.{$ext}";
            if (is_file(public_path($custom))) {
                return asset($custom);
            }
        }

        $nama = strtolower($this->nama_kategori ?? '');
        $map = [
            'tenda' => 'images/kategori/tenda.jpg',
            'carrier' => 'images/kategori/carrier.jpg',
            'tas' => 'images/kategori/carrier.jpg',
            'sepatu' => 'images/kategori/sepatu.jpg',
            'shoe' => 'images/kategori/sepatu.jpg',
            'tracking' => 'images/kategori/tracking-pole.jpg',
            'trekking' => 'images/kategori/tracking-pole.jpg',
            'pole' => 'images/kategori/tracking-pole.jpg',
            'jaket' => 'images/kategori/jaket.jpg',
            'gorpcore' => 'images/kategori/jaket.jpg',
            'sleeping' => 'images/kategori/sleeping.jpg',
            'masak' => 'images/kategori/masak.jpg',
            'logistik' => 'images/kategori/masak.jpg',
            'lampu' => 'images/kategori/lampu.jpg',
            'penerangan' => 'images/kategori/lampu.jpg',
        ];

        foreach ($map as $keyword => $path) {
            if (str_contains($nama, $keyword) && is_file(public_path($path))) {
                return asset($path);
            }
        }

        return asset('images/hero-outdoor.jpg');
    }
}
