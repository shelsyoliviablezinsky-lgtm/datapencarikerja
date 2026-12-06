@extends('layouts.app')
@section('title', 'Cek NIK - Siap Kerja')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <div class="bg-white rounded-2xl border shadow-sm p-6 md:p-8">
        <p class="text-sm font-semibold text-blue-600">LANGKAH 1</p><h1 class="text-2xl font-bold mt-1">Pengecekan NIK</h1>
        <p class="text-sm text-slate-500 mt-2 mb-6">Masukkan 16 digit NIK untuk memeriksa apakah sudah pernah terdaftar.</p>
        <form method="POST" action="{{ route('ceknikproses') }}" class="flex flex-col sm:flex-row gap-3">@csrf<input name="nik" value="{{ old('nik', $nik) }}" maxlength="16" inputmode="numeric" placeholder="Masukkan 16 digit NIK" required class="flex-1 border rounded-lg px-4 py-3"><button class="bg-blue-600 text-white rounded-lg px-6 py-3 font-semibold">Periksa NIK</button></form>
        @error('nik')<p class="text-red-600 text-sm mt-2">{{ $message }}</p>@enderror
        @if($nik !== '')
            @if($hasil)
            <div class="mt-6 rounded-xl bg-amber-50 border border-amber-200 p-4"><p class="font-bold text-amber-900">NIK sudah pernah terdaftar.</p><p class="text-sm text-amber-800 mt-1">Nama: {{ $hasil->nama }}. Jika ada perubahan data atau ingin mendaftar pelatihan lain, silakan hubungi petugas.</p></div>
            @else
            <div class="mt-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4"><p class="font-bold text-emerald-900">NIK belum ditemukan.</p><p class="text-sm text-emerald-800 mt-1">Silakan masuk atau buat akun untuk melanjutkan pendaftaran.</p><div class="flex flex-wrap gap-3 mt-4">@if(auth()->check() && auth()->user()->role === 'user')
<a href="{{ route('user.pencari.create', ['nik' => $nik]) }}" class="bg-emerald-700 text-white rounded-lg px-4 py-2 font-semibold">Lanjut Isi Formulir</a>
@else
<a href="{{ route('register') }}" class="bg-emerald-700 text-white rounded-lg px-4 py-2 font-semibold">Buat Akun</a><a href="{{ route('login') }}" class="border border-emerald-700 text-emerald-800 rounded-lg px-4 py-2 font-semibold">Sudah Punya Akun</a>
@endif</div></div>
            @endif
        @endif
    </div>
</div>
@endsection
