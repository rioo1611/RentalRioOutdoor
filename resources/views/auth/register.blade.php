@extends('layouts.app')

@section('title', 'Registrasi Akun')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-xl border border-stone-200 p-7 space-y-6">
        <div class="space-y-1">
            <h1 class="text-xl font-bold text-stone-900">Registrasi Akun Pelanggan</h1>
            <p class="text-sm text-stone-500">Buat akun baru untuk menyewa alat di RioRentalOutdoor.</p>
        </div>

        <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="nama" class="block text-xs font-semibold text-stone-700 mb-1.5">Nama Lengkap</label>
                <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required
                    class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 focus:border-stone-700 outline-none text-sm"
                    placeholder="Nama sesuai KTP">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-stone-700 mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 focus:border-stone-700 outline-none text-sm"
                    placeholder="nama@email.com">
            </div>

            <div>
                <label for="no_hp" class="block text-xs font-semibold text-stone-700 mb-1.5">Nomor HP / WhatsApp</label>
                <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp') }}" required
                    class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 focus:border-stone-700 outline-none text-sm"
                    placeholder="0812xxxxxxxx">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-stone-700 mb-1.5">Password</label>
                <input id="password" type="password" name="password" required
                    class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 focus:border-stone-700 outline-none text-sm"
                    placeholder="Minimal 6 karakter">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-stone-700 mb-1.5">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                    class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 focus:border-stone-700 outline-none text-sm"
                    placeholder="Ulangi password">
            </div>

            <button type="submit" class="w-full py-2.5 rounded-lg bg-stone-900 hover:bg-stone-800 text-white font-semibold text-sm transition">
                Daftar Akun
            </button>
        </form>

        <div class="pt-4 border-t border-stone-100 text-center text-sm text-stone-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-stone-900 underline underline-offset-4">Login di sini</a>
        </div>
    </div>
</div>
@endsection
