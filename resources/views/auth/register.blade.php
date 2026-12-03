@extends('layouts.app')

@section('title', 'Registrasi Akun')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm p-8 space-y-6">
        <div class="text-center space-y-1.5">
            <h1 class="text-2xl font-extrabold text-slate-900">Registrasi Akun Pelanggan</h1>
            <p class="text-sm text-slate-500">Buat akun baru untuk menyewa alat di RioRentalOutdoor</p>
        </div>

        <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="nama" class="block text-sm font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required
                    class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:border-forest-700 focus:ring-2 focus:ring-forest-600/20 outline-none text-sm"
                    placeholder="Nama sesuai KTP">
            </div>

            <div>
                <label for="email" class="block text-sm font-bold text-slate-700 mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:border-forest-700 focus:ring-2 focus:ring-forest-600/20 outline-none text-sm"
                    placeholder="nama@email.com">
            </div>

            <div>
                <label for="no_hp" class="block text-sm font-bold text-slate-700 mb-1.5">Nomor HP / WhatsApp</label>
                <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp') }}" required
                    class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:border-forest-700 focus:ring-2 focus:ring-forest-600/20 outline-none text-sm"
                    placeholder="0812xxxxxxxx">
            </div>

            <div>
                <label for="password" class="block text-sm font-bold text-slate-700 mb-1.5">Password</label>
                <input id="password" type="password" name="password" required
                    class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:border-forest-700 focus:ring-2 focus:ring-forest-600/20 outline-none text-sm"
                    placeholder="Minimal 6 karakter">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-bold text-slate-700 mb-1.5">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                    class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:border-forest-700 focus:ring-2 focus:ring-forest-600/20 outline-none text-sm"
                    placeholder="Ulangi password">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-forest-800 hover:bg-forest-900 text-white font-extrabold text-sm shadow-sm transition">
                Daftar Akun
            </button>
        </form>

        <div class="pt-4 border-t border-stone-100 text-center text-sm text-slate-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-forest-800 hover:underline">Login di sini</a>
        </div>
    </div>
</div>
@endsection
