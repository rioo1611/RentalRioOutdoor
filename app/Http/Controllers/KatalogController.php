<?php

namespace App\Http\Controllers;

use App\Models\AlatOutdoor;
use App\Models\Kategori;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KatalogController extends Controller
{
    public function home(): View
    {
        $kategoriList = Kategori::withCount('alatOutdoor')
            ->withMin('alatOutdoor', 'harga_per_hari')
            ->orderBy('id_kategori')
            ->get();

        $alatUnggulan = AlatOutdoor::with('kategori')
            ->where('status', 'Tersedia')
            ->where('stok', '>', 0)
            ->orderByDesc('harga_per_hari')
            ->take(3)
            ->get();

        $alatKatalogPreview = AlatOutdoor::with('kategori')
            ->orderByRaw("CASE WHEN status = 'Tersedia' AND stok > 0 THEN 0 ELSE 1 END")
            ->orderBy('id_alat')
            ->take(6)
            ->get();

        $totalAlat = AlatOutdoor::count();
        $totalTersedia = AlatOutdoor::where('status', 'Tersedia')->where('stok', '>', 0)->count();

        return view('home', compact('kategoriList', 'alatUnggulan', 'alatKatalogPreview', 'totalAlat', 'totalTersedia'));
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $idKategori = $request->query('kategori');
        $ketersediaan = $request->query('ketersediaan', 'semua');

        $cartDates = session('cart_dates', [
            'tgl_sewa' => now()->toDateString(),
            'tgl_kembali' => now()->addDays(2)->toDateString(),
        ]);

        $tglSewa = $request->query('tgl_sewa', $cartDates['tgl_sewa']);
        $tglKembali = $request->query('tgl_kembali', $cartDates['tgl_kembali']);

        if (strtotime($tglKembali) < strtotime($tglSewa)) {
            $tglKembali = $tglSewa;
        }

        $durasi = Penyewaan::hitungDurasi($tglSewa, $tglKembali);

        $query = AlatOutdoor::with('kategori');

        if ($search !== '') {
            $query->where('nama_alat', 'like', "%{$search}%");
        }

        if (! empty($idKategori)) {
            $query->where('id_kategori', (int) $idKategori);
        }

        if ($ketersediaan === 'tersedia') {
            $query->where('status', 'Tersedia')->where('stok', '>', 0);
        }

        $alatList = $query->orderByRaw("CASE WHEN status = 'Tersedia' AND stok > 0 THEN 0 ELSE 1 END")
            ->orderBy('nama_alat')
            ->get();

        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('katalog.index', compact(
            'alatList',
            'kategoriList',
            'search',
            'idKategori',
            'ketersediaan',
            'tglSewa',
            'tglKembali',
            'durasi'
        ));
    }
}
