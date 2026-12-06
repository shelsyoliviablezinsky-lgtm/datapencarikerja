@extends('layouts.app')
@section('title', 'Dashboard Pengguna - Siap Kerja')
@section('content')
<div class="max-w-5xl mx-auto px-4 py-9">
    <div class="flex flex-wrap justify-between items-center gap-4 mb-7">
        <div><p class="text-sm text-blue-600 font-semibold">AKUN PENCARI KERJA</p><h1 class="text-2xl font-bold">Halo, {{ auth()->user()->name }}</h1><p class="text-slate-500 text-sm">Pantau pendaftaran pelatihan kamu di sini.</p></div>
        <a href="{{ route('ceknik') }}" class="bg-blue-600 text-white rounded-lg px-5 py-3 font-semibold">Cek NIK / Mulai Daftar</a>
    </div>
    <div class="bg-white border rounded-2xl overflow-hidden">
        <div class="p-5 border-b font-bold">Riwayat Pendaftaran</div>
        @forelse($pendaftaran as $item)
        <div class="p-5 border-b flex flex-wrap justify-between gap-3">
            <div><p class="font-semibold">{{ $item->bidang_pelatihan }}</p><p class="text-sm text-slate-500">{{ $item->nama }} · {{ $item->tanggal_pengisian?->format('d-m-Y') }}</p><p class="text-sm mt-1">Status Kepala Dusun: <strong>{{ $item->status_kepala_dusun }}</strong></p></div>
            <a class="text-blue-600 font-semibold" href="{{ route('user.pencari.show', $item) }}">Lihat Bukti →</a>
        </div>
        @empty
        <div class="p-8 text-center text-slate-500">Belum ada pendaftaran. Mulai dengan melakukan pengecekan NIK.</div>
        @endforelse
    </div>
</div>
@endsection
