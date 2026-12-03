<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Penyewaan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenyewaanAdminController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'semua');

        $query = Penyewaan::with(['user', 'pembayaran', 'pengembalian', 'detailPenyewaan.alat']);

        if ($status !== 'semua' && $status !== '') {
            $query->where('status_sewa', $status);
        }

        $penyewaanList = $query->orderByDesc('id_sewa')->get();

        $counts = Penyewaan::select('status_sewa', DB::raw('COUNT(*) as total'))
            ->groupBy('status_sewa')
            ->pluck('total', 'status_sewa');

        return view('admin.penyewaan.index', compact('penyewaanList', 'status', 'counts'));
    }

    public function show(int $id_sewa): View
    {
        $penyewaan = Penyewaan::with(['user', 'detailPenyewaan.alat.kategori', 'pembayaran', 'pengembalian'])
            ->findOrFail($id_sewa);

        $hariIni = Carbon::today();
        $hariTelat = max(0, (int) $penyewaan->tgl_kembali->copy()->startOfDay()->diffInDays($hariIni, false));
        $estimasiDendaTelat = $hariTelat * $penyewaan->tarifHarianTotal();

        return view('admin.penyewaan.show', compact('penyewaan', 'hariTelat', 'estimasiDendaTelat'));
    }

    public function verifikasi(Request $request, int $id_sewa): RedirectResponse
    {
        $validated = $request->validate([
            'aksi' => ['required', 'in:setujui,tolak'],
        ]);

        $penyewaan = Penyewaan::with('pembayaran')->findOrFail($id_sewa);

        if ($penyewaan->status_sewa !== 'Menunggu Verifikasi') {
            return redirect()->route('admin.penyewaan.show', $id_sewa)
                ->with('error', 'Pesanan ini tidak sedang menunggu verifikasi.');
        }

        DB::transaction(function () use ($penyewaan, $validated) {
            if ($validated['aksi'] === 'setujui') {
                $penyewaan->status_sewa = 'Disetujui';
                $penyewaan->save();

                if ($penyewaan->pembayaran) {
                    $penyewaan->pembayaran->status_bayar = 'Terverifikasi';
                    $penyewaan->pembayaran->save();
                }
            } else {
                $penyewaan->status_sewa = 'Ditolak';
                $penyewaan->save();

                if ($penyewaan->pembayaran) {
                    $penyewaan->pembayaran->status_bayar = 'Ditolak';
                    $penyewaan->pembayaran->save();
                }
            }
        });

        $msg = $validated['aksi'] === 'setujui'
            ? 'Pembayaran & KTP disetujui! Pelanggan kini dapat mengambil alat.'
            : 'Pesanan ditolak. Pelanggan dapat mengunggah ulang bukti bayar/KTP.';

        return redirect()->route('admin.penyewaan.show', $id_sewa)->with('success', $msg);
    }

    public function ambilAlat(int $id_sewa): RedirectResponse
    {
        $penyewaan = Penyewaan::findOrFail($id_sewa);

        if ($penyewaan->status_sewa !== 'Disetujui') {
            return redirect()->route('admin.penyewaan.show', $id_sewa)
                ->with('error', 'Alat hanya dapat diambil setelah verifikasi disetujui.');
        }

        $penyewaan->status_sewa = 'Sedang Disewa';
        $penyewaan->save();

        return redirect()->route('admin.penyewaan.show', $id_sewa)
            ->with('success', 'Pengambilan alat dicatat. Status: Sedang Disewa.');
    }

    public function prosesPengembalian(Request $request, int $id_sewa): RedirectResponse
    {
        $validated = $request->validate([
            'tgl_dikembalikan' => ['required', 'date'],
            'kondisi_alat' => ['required', 'string', 'max:100'],
            'denda' => ['required', 'integer', 'min:0'],
        ], [
            'tgl_dikembalikan.required' => 'Tanggal pengembalian wajib diisi.',
            'kondisi_alat.required' => 'Kondisi alat wajib dipilih/diisi.',
            'denda.required' => 'Nominal denda wajib diisi (isi 0 jika aman & tepat waktu).',
            'denda.min' => 'Nominal denda tidak boleh negatif.',
        ]);

        $penyewaan = Penyewaan::with('detailPenyewaan')->findOrFail($id_sewa);

        if ($penyewaan->status_sewa !== 'Sedang Disewa') {
            return redirect()->route('admin.penyewaan.show', $id_sewa)
                ->with('error', 'Pengembalian hanya dapat diproses saat status Sedang Disewa.');
        }

        DB::transaction(function () use ($penyewaan, $validated) {
            Pengembalian::create([
                'id_sewa' => $penyewaan->id_sewa,
                'tgl_dikembalikan' => $validated['tgl_dikembalikan'],
                'kondisi_alat' => $validated['kondisi_alat'],
                'denda' => (int) $validated['denda'],
            ]);

            $penyewaan->status_sewa = 'Selesai';
            $penyewaan->save();

            $penyewaan->restoreAllStock();
        });

        return redirect()->route('admin.penyewaan.show', $id_sewa)
            ->with('success', 'Pengembalian selesai dicatat! Status: Selesai & Stok Kembali.');
    }

    public function batalkan(int $id_sewa): RedirectResponse
    {
        $penyewaan = Penyewaan::with('detailPenyewaan')->findOrFail($id_sewa);

        if (! in_array($penyewaan->status_sewa, ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Ditolak'], true)) {
            return redirect()->route('admin.penyewaan.show', $id_sewa)
                ->with('error', 'Pesanan yang sudah disetujui/disewa/selesai tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($penyewaan) {
            $penyewaan->restoreAllStock();
            $penyewaan->status_sewa = 'Dibatalkan';
            $penyewaan->save();
        });

        return redirect()->route('admin.penyewaan.show', $id_sewa)
            ->with('success', 'Pesanan dibatalkan dan stok alat dikembalikan.');
    }

    public function pengembalianIndex(): View
    {
        $pengembalianList = Pengembalian::with(['penyewaan.user', 'penyewaan.detailPenyewaan.alat'])
            ->orderByDesc('id_kembali')
            ->get();

        $totalDenda = (int) $pengembalianList->sum('denda');
        $totalSewa = (int) $pengembalianList->sum(fn ($item) => $item->penyewaan?->total_harga ?? 0);

        return view('admin.pengembalian.index', compact('pengembalianList', 'totalDenda', 'totalSewa'));
    }
}
