@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white border border-slate-200 rounded-md p-6">
    <h1 class="text-lg font-bold text-slate-900 mb-1">Modul 1: Login dan Autentikasi</h1>
    <p class="text-xs text-slate-500 mb-5">Masuk menggunakan akun terdaftar untuk mengakses sistem inventory.</p>

    <form method="POST" action="{{ route('auth.login') }}" class="space-y-4 text-xs">
        @csrf
        <div>
            <label class="block text-slate-600 mb-1">Username atau Email</label>
            <input type="text" name="login" value="{{ old('login') }}" required autofocus
                   class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-[#23538a]">
        </div>

        <div>
            <label class="block text-slate-600 mb-1">Kata Sandi</label>
            <input type="password" name="password" required
                   class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-[#23538a]">
        </div>

        <div class="flex items-center justify-between pt-1">
            <label class="inline-flex items-center gap-2 text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300">
                <span>Ingat saya</span>
            </label>
        </div>

        <button type="submit"
                class="w-full py-2.5 text-sm font-semibold bg-[#23538a] text-white rounded hover:bg-[#1c4370]">
            Masuk
        </button>
    </form>
</div>
@endsection