<div class="space-y-4">
    <div>
        <label for="id_kategori" class="block text-xs font-semibold text-stone-700 mb-1.5">Kategori</label>
        <select id="id_kategori" name="id_kategori" required
            class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 bg-white text-sm font-medium focus:border-stone-700 outline-none">
            <option value="">-- Pilih Kategori --</option>
            @foreach($kategoriList as $kat)
                <option value="{{ $kat->id_kategori }}" @selected((string) old('id_kategori', $alat->id_kategori ?? '') === (string) $kat->id_kategori)>
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="nama_alat" class="block text-xs font-semibold text-stone-700 mb-1.5">Nama Alat Outdoor</label>
        <input type="text" id="nama_alat" name="nama_alat" value="{{ old('nama_alat', $alat->nama_alat ?? '') }}" required
            placeholder="Contoh: Tenda Dome Waterproof 4 Orang"
            class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm focus:border-stone-700 outline-none">
    </div>

    <div class="grid sm:grid-cols-3 gap-4">
        <div>
            <label for="harga_per_hari" class="block text-xs font-semibold text-stone-700 mb-1.5">Harga / Hari (Rp)</label>
            <input type="number" id="harga_per_hari" name="harga_per_hari" value="{{ old('harga_per_hari', $alat->harga_per_hari ?? 25000) }}" min="1000" step="500" required
                class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm font-semibold focus:border-stone-700 outline-none">
        </div>

        <div>
            <label for="stok" class="block text-xs font-semibold text-stone-700 mb-1.5">Stok Unit</label>
            <input type="number" id="stok" name="stok" value="{{ old('stok', $alat->stok ?? 1) }}" min="0" required
                class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm font-semibold focus:border-stone-700 outline-none">
        </div>

        <div>
            <label for="status" class="block text-xs font-semibold text-stone-700 mb-1.5">Status</label>
            <select id="status" name="status" required
                class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 bg-white text-sm font-medium focus:border-stone-700 outline-none">
                @foreach(['Tersedia', 'Habis', 'Nonaktif'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $alat->status ?? 'Tersedia') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
