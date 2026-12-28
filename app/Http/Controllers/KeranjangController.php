<?php

namespace App\Http\Controllers;

use App\Models\AlatOutdoor;
use App\Models\Penyewaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KeranjangController extends Controller
{
    public function index(): View
    {
        $data = $this->buildCartSummary();

        return view('keranjang.index', $data);
    }

    public function tambah(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_alat' => ['required', 'integer', 'exists:alat_outdoor,id_alat'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'warna' => ['nullable', 'string', 'max:40'],
            'tgl_sewa' => ['nullable', 'date', 'after_or_equal:today'],
            'tgl_kembali' => ['nullable', 'date'],
        ]);

        $alat = AlatOutdoor::findOrFail($validated['id_alat']);

        if (! $alat->isAvailable()) {
            return redirect()
                ->route('katalog.index')
                ->with('error', "Stok alat \"{$alat->nama_alat}\" sedang tidak tersedia.");
        }

        $cart = session('cart', []);
        $currentQty = (int) ($cart[$alat->id_alat] ?? 0);
        $requestedQty = $currentQty + (int) $validated['jumlah'];

        if ($requestedQty > $alat->stok) {
            return redirect()
                ->route('katalog.index')
                ->with('error', "Stok \"{$alat->nama_alat}\" tidak mencukupi (tersedia {$alat->stok} unit).");
        }

        $cart[$alat->id_alat] = $requestedQty;
        session(['cart' => $cart]);

        $varianList = $alat->varianWarna();
        if (! empty($varianList)) {
            $chosen = trim((string) ($validated['warna'] ?? ''));
            $validNames = array_column($varianList, 'nama');
            if (! in_array($chosen, $validNames, true)) {
                $chosen = $validNames[0];
            }
            $variants = session('cart_variants', []);
            $variants[$alat->id_alat] = $chosen;
            session(['cart_variants' => $variants]);
        }

        if (! empty($validated['tgl_sewa']) && ! empty($validated['tgl_kembali'])) {
            $tglSewa = $validated['tgl_sewa'];
            $tglKembali = strtotime($validated['tgl_kembali']) >= strtotime($tglSewa)
                ? $validated['tgl_kembali']
                : $tglSewa;

            session(['cart_dates' => [
                'tgl_sewa' => $tglSewa,
                'tgl_kembali' => $tglKembali,
            ]]);
        }

        $warnaMsg = session("cart_variants.{$alat->id_alat}")
            ? ' (Warna: ' . session("cart_variants.{$alat->id_alat}") . ')'
            : '';

        return redirect()
            ->route('keranjang.index')
            ->with('success', "\"{$alat->nama_alat}\"{$warnaMsg} berhasil ditambahkan ke keranjang.");
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tgl_sewa' => ['required', 'date', 'after_or_equal:today'],
            'tgl_kembali' => ['required', 'date', 'after_or_equal:tgl_sewa'],
            'jumlah' => ['array'],
            'jumlah.*' => ['integer', 'min:1'],
            'warna' => ['array'],
            'warna.*' => ['nullable', 'string', 'max:40'],
        ], [
            'tgl_sewa.after_or_equal' => 'Tanggal sewa tidak boleh di masa lalu.',
            'tgl_kembali.after_or_equal' => 'Tanggal kembali harus sama atau setelah tanggal sewa.',
        ]);

        session(['cart_dates' => [
            'tgl_sewa' => $validated['tgl_sewa'],
            'tgl_kembali' => $validated['tgl_kembali'],
        ]]);

        $cart = session('cart', []);
        $variants = session('cart_variants', []);
        $warnings = [];

        foreach ($validated['jumlah'] ?? [] as $idAlat => $qty) {
            $idAlat = (int) $idAlat;
            if (! isset($cart[$idAlat])) {
                continue;
            }

            $alat = AlatOutdoor::find($idAlat);
            if (! $alat || ! $alat->isAvailable()) {
                unset($cart[$idAlat], $variants[$idAlat]);
                $warnings[] = 'Sebagian alat dihapus karena stok sudah habis.';
                continue;
            }

            if ($qty > $alat->stok) {
                $cart[$idAlat] = $alat->stok;
                $warnings[] = "Jumlah \"{$alat->nama_alat}\" disesuaikan ke maksimal stok ({$alat->stok}).";
            } else {
                $cart[$idAlat] = (int) $qty;
            }

            $varianList = $alat->varianWarna();
            if (! empty($varianList) && isset($validated['warna'][$idAlat])) {
                $validNames = array_column($varianList, 'nama');
                $chosen = (string) $validated['warna'][$idAlat];
                if (in_array($chosen, $validNames, true)) {
                    $variants[$idAlat] = $chosen;
                }
            }
        }

        session(['cart' => $cart, 'cart_variants' => $variants]);

        $redirect = redirect()->route('keranjang.index')->with('success', 'Keranjang dan tanggal sewa diperbarui.');
        if (! empty($warnings)) {
            $redirect->with('error', implode(' ', $warnings));
        }

        return $redirect;
    }

    public function hapus(int $id_alat): RedirectResponse
    {
        $cart = session('cart', []);
        $variants = session('cart_variants', []);
        unset($cart[$id_alat], $variants[$id_alat]);
        session(['cart' => $cart, 'cart_variants' => $variants]);

        return redirect()->route('keranjang.index')->with('success', 'Alat dihapus dari keranjang.');
    }

    public function buildCartSummary(): array
    {
        $cart = session('cart', []);
        $variants = session('cart_variants', []);
        $dates = session('cart_dates', [
            'tgl_sewa' => now()->toDateString(),
            'tgl_kembali' => now()->addDays(2)->toDateString(),
        ]);

        $tglSewa = $dates['tgl_sewa'];
        $tglKembali = strtotime($dates['tgl_kembali']) >= strtotime($tglSewa) ? $dates['tgl_kembali'] : $tglSewa;
        $durasi = Penyewaan::hitungDurasi($tglSewa, $tglKembali);

        $alatMap = AlatOutdoor::with('kategori')
            ->whereIn('id_alat', array_keys($cart))
            ->get()
            ->keyBy('id_alat');

        $items = [];
        $totalHarga = 0;
        $hasStockIssue = false;

        foreach ($cart as $idAlat => $jumlah) {
            $alat = $alatMap->get((int) $idAlat);
            if (! $alat) {
                continue;
            }

            $cukup = $alat->isAvailable() && $alat->stok >= $jumlah;
            if (! $cukup) {
                $hasStockIssue = true;
            }

            $subtotal = $alat->harga_per_hari * (int) $jumlah * $durasi;
            $totalHarga += $subtotal;

            $varianList = $alat->varianWarna();
            $warna = $variants[$idAlat] ?? ($varianList[0]['nama'] ?? null);

            $items[] = [
                'alat' => $alat,
                'jumlah' => (int) $jumlah,
                'warna' => $warna,
                'subtotal' => $subtotal,
                'cukup' => $cukup,
            ];
        }

        return [
            'items' => $items,
            'tglSewa' => $tglSewa,
            'tglKembali' => $tglKembali,
            'durasi' => $durasi,
            'totalHarga' => $totalHarga,
            'hasStockIssue' => $hasStockIssue,
        ];
    }
}
