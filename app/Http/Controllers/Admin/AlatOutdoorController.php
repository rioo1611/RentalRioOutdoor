<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlatOutdoor;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlatOutdoorController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $idKategori = $request->query('kategori');

        $query = AlatOutdoor::with('kategori');

        if ($search !== '') {
            $query->where('nama_alat', 'like', "%{$search}%");
        }

        if (! empty($idKategori)) {
            $query->where('id_kategori', (int) $idKategori);
        }

        $alatList = $query->orderByDesc('id_alat')->get();
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('admin.alat.index', compact('alatList', 'kategoriList', 'search', 'idKategori'));
    }

    public function create(): View
    {
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('admin.alat.create', compact('kategoriList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAlat($request);

        if ((int) $validated['stok'] === 0 && $validated['status'] === 'Tersedia') {
            $validated['status'] = 'Habis';
        }

        AlatOutdoor::create($validated);

        return redirect()->route('admin.alat.index')->with('success', 'Data alat outdoor berhasil ditambahkan.');
    }

    public function edit(int $id_alat): View
    {
        $alat = AlatOutdoor::findOrFail($id_alat);
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('admin.alat.edit', compact('alat', 'kategoriList'));
    }

    public function update(Request $request, int $id_alat): RedirectResponse
    {
        $alat = AlatOutdoor::findOrFail($id_alat);
        $validated = $this->validateAlat($request);

        if ((int) $validated['stok'] === 0 && $validated['status'] === 'Tersedia') {
            $validated['status'] = 'Habis';
        } elseif ((int) $validated['stok'] > 0 && $validated['status'] === 'Habis') {
            $validated['status'] = 'Tersedia';
        }

        $alat->update($validated);

        return redirect()->route('admin.alat.index')->with('success', 'Data alat outdoor berhasil diperbarui.');
    }

    public function destroy(int $id_alat): RedirectResponse
    {
        $alat = AlatOutdoor::findOrFail($id_alat);

        if ($alat->detailPenyewaan()->exists()) {
            return redirect()->route('admin.alat.index')
                ->with('error', 'Alat tidak dapat dihapus karena sudah tercatat dalam riwayat penyewaan. Ubah status menjadi Nonaktif jika tidak disewakan lagi.');
        }

        $alat->delete();

        return redirect()->route('admin.alat.index')->with('success', 'Alat outdoor berhasil dihapus.');
    }

    private function validateAlat(Request $request): array
    {
        return $request->validate([
            'id_kategori' => ['required', 'integer', 'exists:kategori,id_kategori'],
            'nama_alat' => ['required', 'string', 'max:120'],
            'harga_per_hari' => ['required', 'integer', 'min:1000'],
            'stok' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:Tersedia,Habis,Nonaktif'],
        ], [
            'id_kategori.required' => 'Kategori wajib dipilih.',
            'nama_alat.required' => 'Nama alat wajib diisi.',
            'harga_per_hari.required' => 'Harga per hari wajib diisi.',
            'harga_per_hari.min' => 'Harga per hari minimal Rp 1.000.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.min' => 'Stok tidak boleh negatif.',
        ]);
    }
}
