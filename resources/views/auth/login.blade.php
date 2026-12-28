@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-7 space-y-6">
        <div class="space-y-1">
            <h1 class="text-xl font-extrabold text-slate-900">Login Akun</h1>
            <p class="text-sm text-slate-500">Masuk ke RioRentalOutdoor sebagai Admin atau Pelanggan.</p>
        </div>

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-blue-600 outline-none text-sm"
                    placeholder="nama@email.com">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
                <input id="password" type="password" name="password" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-blue-600 outline-none text-sm"
                    placeholder="Masukkan password">
            </div>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm transition shadow-sm">
                Login Sekarang
            </button>
        </form>

        <div class="pt-4 border-t border-slate-100 text-center text-sm text-slate-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:underline">Registrasi Akun</a>
        </div>

        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 space-y-2 text-xs">
            <p class="font-bold text-slate-700">Akun Demo:</p>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" onclick="fillDemo('admin@riorental.com', 'password')"
                    class="p-2.5 rounded-lg bg-white border border-slate-200 hover:border-blue-500 text-left transition">
                    <span class="block font-bold text-slate-900">Admin</span>
                    <span class="text-[11px] text-slate-500 truncate block">admin@riorental.com</span>
                </button>
                <button type="button" onclick="fillDemo('rio@riorental.com', 'password')"
                    class="p-2.5 rounded-lg bg-white border border-slate-200 hover:border-blue-500 text-left transition">
                    <span class="block font-bold text-slate-900">Pelanggan</span>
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
