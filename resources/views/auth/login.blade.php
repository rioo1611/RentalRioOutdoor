@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm p-8 space-y-6">
        <div class="text-center space-y-1.5">
            <h1 class="text-2xl font-extrabold text-slate-900">Login RioRentalOutdoor</h1>
            <p class="text-sm text-slate-500">Masuk sebagai Admin atau Pelanggan</p>
        </div>

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-bold text-slate-700 mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:border-forest-700 focus:ring-2 focus:ring-forest-600/20 outline-none text-sm"
                    placeholder="contoh@email.com">
            </div>

            <div>
                <label for="password" class="block text-sm font-bold text-slate-700 mb-1.5">Password</label>
                <input id="password" type="password" name="password" required
                    class="w-full px-4 py-2.5 rounded-xl border border-stone-300 focus:border-forest-700 focus:ring-2 focus:ring-forest-600/20 outline-none text-sm"
                    placeholder="Masukkan password">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-forest-800 hover:bg-forest-900 text-white font-extrabold text-sm shadow-sm transition">
                Login Sekarang
            </button>
        </form>

        <div class="pt-4 border-t border-stone-100 text-center text-sm text-slate-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-forest-800 hover:underline">Registrasi Akun</a>
        </div>

        <div class="bg-stone-50 border border-stone-200 rounded-2xl p-4 space-y-2.5 text-xs">
            <p class="font-bold text-slate-700">Akun Demo Cepat (Data Seeder MySQL):</p>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" onclick="fillDemo('admin@riorental.com', 'password')"
                    class="p-2.5 rounded-xl bg-white border border-stone-200 hover:border-amber-500 text-left transition">
                    <span class="block font-extrabold text-amber-700">Admin</span>
                    <span class="text-[11px] text-slate-500 truncate block">admin@riorental.com</span>
                </button>
                <button type="button" onclick="fillDemo('rio@riorental.com', 'password')"
                    class="p-2.5 rounded-xl bg-white border border-stone-200 hover:border-forest-600 text-left transition">
                    <span class="block font-extrabold text-forest-800">Pelanggan</span>
                    <span class="text-[11px] text-slate-500 truncate block">rio@riorental.com</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function fillDemo(email, password) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = password;
}
</script>
@endsection
