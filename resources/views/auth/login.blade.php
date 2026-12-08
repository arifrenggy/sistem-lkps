@extends('layouts.app')

@section('title', 'Login - Sistem Pendalaman Infokom')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-10 bg-slate-100">
    <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg border border-slate-200">
        <div class="text-center mb-6">
            <span class="inline-block rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                Portal LKPS LAM-INFOKOM
            </span>
            <h1 class="mt-3 text-2xl font-bold text-slate-900">Sistem Pendalaman Infokom</h1>
            <p class="mt-1 text-sm text-slate-500">Masuk sesuai peran akun Anda (Mahasiswa, Dosen, atau Staf)</p>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email Kampus</label>
                <input id="loginEmail" type="email" name="email" value="{{ old('email') }}" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi</label>
                <input id="loginPassword" type="password" name="password" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
            </div>
            <button type="submit" class="w-full rounded-xl bg-indigo-600 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                Masuk ke Sistem
            </button>
        </form>

        <div class="mt-6 border-t border-slate-200 pt-4">
            <p class="text-xs font-semibold text-slate-500 mb-2">Isi Cepat Akun Uji Coba (Password: <code class="text-slate-700">password123</code>):</p>
            <div class="grid grid-cols-3 gap-2 text-xs">
                <button type="button" onclick="fillDemo('mahasiswa@kampus.ac.id')" class="rounded-lg border border-slate-200 py-2 font-medium hover:bg-slate-50">Mahasiswa</button>
                <button type="button" onclick="fillDemo('dosen@kampus.ac.id')" class="rounded-lg border border-slate-200 py-2 font-medium hover:bg-slate-50">Dosen DTPR</button>
                <button type="button" onclick="fillDemo('staf@kampus.ac.id')" class="rounded-lg border border-slate-200 py-2 font-medium hover:bg-slate-50">Staf / Tendik</button>
            </div>
        </div>
    </div>
</div>

<script>
    function fillDemo(email) {
        document.getElementById('loginEmail').value = email;
        document.getElementById('loginPassword').value = 'password123';
    }
</script>
@endsection