<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlatOutdoor;
use App\Models\Kategori;
use App\Models\Pengembalian;
use App\Models\Penyewaan;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_alat' => AlatOutdoor::count(),
            'total_stok' => (int) AlatOutdoor::sum('stok'),
            'total_kategori' => Kategori::count(),
            'total_pelanggan' => User::where('role', 'pelanggan')->count(),
            'perlu_verifikasi' => Penyewaan::where('status_sewa', 'Menunggu Verifikasi')->count(),
            'siap_diambil' => Penyewaan::where('status_sewa', 'Disetujui')->count(),
            'sedang_disewa' => Penyewaan::where('status_sewa', 'Sedang Disewa')->count(),
            'selesai' => Penyewaan::where('status_sewa', 'Selesai')->count(),
            'pendapatan_sewa' => (int) Penyewaan::whereIn('status_sewa', ['Disetujui', 'Sedang Disewa', 'Selesai'])->sum('total_harga'),
            'total_denda' => (int) Pengembalian::sum('denda'),
        ];

        $perluVerifikasi = Penyewaan::with(['user', 'pembayaran', 'detailPenyewaan.alat'])
            ->where('status_sewa', 'Menunggu Verifikasi')
            ->orderBy('id_sewa')
            ->get();

        $sedangDisewa = Penyewaan::with(['user', 'detailPenyewaan.alat'])
            ->whereIn('status_sewa', ['Disetujui', 'Sedang Disewa'])
            ->orderBy('tgl_kembali')
            ->get();

        return view('admin.dashboard', compact('stats', 'perluVerifikasi', 'sedangDisewa'));
    }
}
