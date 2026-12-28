<?php

namespace App\Http\Controllers;

use App\Models\AlatOutdoor;
use App\Models\DetailPenyewaan;
use App\Models\Pembayaran;
use App\Models\Penyewaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class PenyewaanController extends Controller
{
    public function index(Request $request): View
    {
        $penyewaanList = Penyewaan::with(['detailPenyewaan.alat', 'pembayaran', 'pengembalian'])
            ->where('id_user', $request->user()->id_user)
            ->orderByDesc('id_sewa')
            ->get();

        return view('penyewaan.index', compact('penyewaanList'));
    }

    public function show(Request $request, int $id_sewa): View
    {
        $penyewaan = Penyewaan::with(['user', 'detailPenyewaan.alat.kategori', 'pembayaran', 'pengembalian'])
            ->where('id_user', $request->user()->id_user)
            ->findOrFail($id_sewa);

        return view('penyewaan.show', compact('penyewaan'));
    }

    public function checkoutForm(KeranjangController $keranjangController): View|RedirectResponse
    {
        $summary = $keranjangController->buildCartSummary();

        if (empty($summary['items'])) {
            return redirect()->route('katalog.index')->with('error', 'Keranjang Anda masih kosong. Silakan pilih alat terlebih dahulu.');
        }

        if ($summary['hasStockIssue']) {
            return redirect()->route('keranjang.index')->with('error', 'Beberapa alat di keranjang stoknya tidak mencukupi. Harap periksa kembali.');
        }

        return view('penyewaan.checkout', $summary);
    }

    public function checkoutStore(Request $request): RedirectResponse
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('katalog.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        $validated = $request->validate([
            'tgl_sewa' => ['required', 'date', 'after_or_equal:today'],
            'tgl_kembali' => ['required', 'date', 'after_or_equal:tgl_sewa'],
            'foto_ktp' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'tgl_sewa.required' => 'Tanggal sewa wajib diisi.',
            'tgl_sewa.after_or_equal' => 'Tanggal sewa tidak boleh di masa lalu.',
            'tgl_kembali.required' => 'Tanggal kembali wajib diisi.',
            'tgl_kembali.after_or_equal' => 'Tanggal kembali harus sama atau setelah tanggal sewa.',
            'foto_ktp.required' => 'Foto jaminan KTP wajib diunggah.',
            'foto_ktp.image' => 'File KTP harus berupa gambar (JPG, PNG, WEBP).',
            'foto_ktp.max' => 'Ukuran file KTP maksimal 2 MB.',
        ]);

        $ktpPath = $request->file('foto_ktp')->store('ktp', 'public');
        $durasi = Penyewaan::hitungDurasi($validated['tgl_sewa'], $validated['tgl_kembali']);

        try {
            $penyewaan = DB::transaction(function () use ($request, $cart, $validated, $ktpPath, $durasi) {
                $totalHarga = 0;
                $detailRows = [];

                foreach ($cart as $idAlat => $jumlah) {
                    $alat = AlatOutdoor::where('id_alat', (int) $idAlat)->lockForUpdate()->first();

                    if (! $alat || ! $alat->isAvailable() || $alat->stok < (int) $jumlah) {
                        $nama = $alat ? $alat->nama_alat : 'Alat';
                        throw new RuntimeException("Stok \"{$nama}\" tidak tersedia atau tidak mencukupi.");
                    }

                    $subtotal = $alat->harga_per_hari * (int) $jumlah * $durasi;
                    $totalHarga += $subtotal;

                    $detailRows[] = [
                        'alat' => $alat,
                        'jumlah' => (int) $jumlah,
                        'subtotal' => $subtotal,
                    ];
                }

                $sewa = Penyewaan::create([
                    'id_user' => $request->user()->id_user,
                    'tgl_sewa' => $validated['tgl_sewa'],
                    'tgl_kembali' => $validated['tgl_kembali'],
                    'total_harga' => $totalHarga,
                    'foto_ktp' => $ktpPath,
                    'status_sewa' => 'Menunggu Pembayaran',
                ]);

                foreach ($detailRows as $row) {
                    DetailPenyewaan::create([
                        'id_sewa' => $sewa->id_sewa,
                        'id_alat' => $row['alat']->id_alat,
                        'jumlah' => $row['jumlah'],
                        'subtotal' => $row['subtotal'],
                    ]);

                    $row['alat']->adjustStock(-$row['jumlah']);
                }

                return $sewa;
            });
        } catch (RuntimeException $e) {
            Storage::disk('public')->delete($ktpPath);

            return redirect()->route('keranjang.index')->with('error', $e->getMessage());
        }

        if (! empty($variants = session('cart_variants', []))) {
            session(["sewa_warna.{$penyewaan->id_sewa}" => $variants]);
        }

        session()->forget(['cart', 'cart_dates', 'cart_variants']);

        return redirect()
            ->route('pembayaran.form', $penyewaan->id_sewa)
            ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran dan unggah bukti transfer.');
    }

    public function pembayaranForm(Request $request, int $id_sewa): View|RedirectResponse
    {
        $penyewaan = Penyewaan::with(['detailPenyewaan.alat', 'pembayaran'])
            ->where('id_user', $request->user()->id_user)
            ->findOrFail($id_sewa);

        if (! in_array($penyewaan->status_sewa, ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Ditolak'], true)) {
            return redirect()->route('penyewaan.show', $penyewaan->id_sewa);
        }

        return view('penyewaan.pembayaran', compact('penyewaan'));
    }

    public function pembayaranStore(Request $request, int $id_sewa): RedirectResponse
    {
        $penyewaan = Penyewaan::with('pembayaran')
            ->where('id_user', $request->user()->id_user)
            ->findOrFail($id_sewa);

        if (! in_array($penyewaan->status_sewa, ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Ditolak'], true)) {
            return redirect()->route('penyewaan.show', $penyewaan->id_sewa)
                ->with('error', 'Pesanan ini tidak lagi dapat diubah pembayarannya.');
        }

        $validated = $request->validate([
            'metode_bayar' => ['required', 'string', 'max:50'],
            'bukti_bayar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto_ktp' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'metode_bayar.required' => 'Metode pembayaran wajib dipilih.',
            'bukti_bayar.required' => 'Bukti transfer wajib diunggah.',
            'bukti_bayar.image' => 'Bukti transfer harus berupa gambar (JPG, PNG, WEBP).',
            'bukti_bayar.max' => 'Ukuran bukti transfer maksimal 2 MB.',
            'foto_ktp.image' => 'File KTP harus berupa gambar (JPG, PNG, WEBP).',
        ]);

        $buktiPath = $request->file('bukti_bayar')->store('bukti_bayar', 'public');
        $newKtpPath = null;
        if ($request->hasFile('foto_ktp')) {
            $newKtpPath = $request->file('foto_ktp')->store('ktp', 'public');
        }

        DB::transaction(function () use ($penyewaan, $validated, $buktiPath, $newKtpPath) {
            if ($penyewaan->pembayaran && $penyewaan->pembayaran->bukti_bayar !== 'bukti_bayar/sample-bukti.svg') {
                Storage::disk('public')->delete($penyewaan->pembayaran->bukti_bayar);
            }

            if ($newKtpPath) {
                if ($penyewaan->foto_ktp && $penyewaan->foto_ktp !== 'ktp/sample-ktp.svg') {
                    Storage::disk('public')->delete($penyewaan->foto_ktp);
                }
                $penyewaan->foto_ktp = $newKtpPath;
            }

            Pembayaran::updateOrCreate(
                ['id_sewa' => $penyewaan->id_sewa],
                [
                    'metode_bayar' => $validated['metode_bayar'],
                    'bukti_bayar' => $buktiPath,
                    'status_bayar' => 'Menunggu Verifikasi',
                ]
            );

            $penyewaan->status_sewa = 'Menunggu Verifikasi';
            $penyewaan->save();
        });

        return redirect()
            ->route('penyewaan.show', $penyewaan->id_sewa)
            ->with('success', 'Bukti pembayaran berhasil dikirim! Menunggu verifikasi Admin.');
    }

    public function batalkan(Request $request, int $id_sewa): RedirectResponse
    {
        $penyewaan = Penyewaan::with('detailPenyewaan')
            ->where('id_user', $request->user()->id_user)
            ->findOrFail($id_sewa);

        if (! in_array($penyewaan->status_sewa, ['Menunggu Pembayaran', 'Ditolak'], true)) {
            return redirect()->route('penyewaan.show', $penyewaan->id_sewa)
                ->with('error', 'Pesanan pada tahap ini tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($penyewaan) {
            $penyewaan->restoreAllStock();
            $penyewaan->status_sewa = 'Dibatalkan';
            $penyewaan->save();
        });

        return redirect()->route('penyewaan.index')
            ->with('success', 'Pesanan dibatalkan dan stok alat telah dikembalikan.');
    }
}
