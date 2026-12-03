@extends('layouts.app')

@section('title', 'Edit Alat Outdoor')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <a href="{{ route('admin.alat.index') }}" class="text-xs font-bold text-forest-700 hover:underline">&larr; Kembali ke Data Alat</a>
        <h1 class="text-2xl font-extrabold text-slate-900 mt-1">Edit Alat — {{ $alat->nama_alat }}</h1>
    </div>

    <form action="{{ route('admin.alat.update', $alat->id_alat) }}" method="POST" class="bg-white border border-stone-200 rounded-2xl p-6 shadow-sm space-y-6">
        @csrf
        @method('PUT')
        @include('admin.alat._form')
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-forest-800 hover:bg-forest-900 text-white text-sm font-bold transition">
                Perbarui Alat
            </button>
            <a href="{{ route('admin.alat.index') }}" class="px-5 py-2.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-slate-700 text-sm font-bold">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
