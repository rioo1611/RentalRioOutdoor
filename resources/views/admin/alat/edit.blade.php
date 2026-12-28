@extends('layouts.app')

@section('title', 'Edit Alat Outdoor')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div>
        <a href="{{ route('admin.alat.index') }}" class="text-xs font-bold text-blue-600 hover:underline">&larr; Kembali ke Data Alat</a>
        <h1 class="text-2xl font-extrabold text-slate-900 mt-1">Edit Alat — {{ $alat->nama_alat }}</h1>
    </div>

    <form action="{{ route('admin.alat.update', $alat->id_alat) }}" method="POST" class="bg-white border border-slate-200 rounded-2xl p-6 space-y-6 shadow-xs">
        @csrf
        @method('PUT')
        @include('admin.alat._form')
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold transition">
                Perbarui Alat
            </button>
            <a href="{{ route('admin.alat.index') }}" class="px-5 py-2.5 rounded-full border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
