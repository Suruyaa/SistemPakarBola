@extends('layouts.app')

@section('title', 'Login Admin — PakarBola CF')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm">
        <h1 class="text-2xl font-black text-slate-900 text-center">Login Panel Admin</h1>
        <p class="text-xs text-slate-500 text-center mt-1 mb-6">Akuisisi Pengetahuan: Kelola Aturan CF, Norma Tes &amp; Bobot OVR</p>

        <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username', 'admin') }}" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm">
            </div>
            <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-3 rounded-xl shadow transition">
                Masuk ke Panel Admin
            </button>
        </form>
    </div>
</div>
@endsection
