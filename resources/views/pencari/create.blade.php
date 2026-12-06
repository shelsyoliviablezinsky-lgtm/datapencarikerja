@extends('layouts.app')
@section('title', 'Formulir Data Pencari Kerja')
@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <div class="mb-6"><p class="text-sm font-semibold text-blue-600">SIAP KERJA · FORMULIR</p><h1 class="text-3xl font-bold text-slate-900 mt-1">Data Pencari Kerja</h1><p class="text-slate-500 mt-2">Isi data sesuai dokumen resmi. Periksa kembali sebelum menyimpan.</p></div>
    <form action="{{ route('user.pencari.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border shadow-sm p-6 md:p-8">
        @csrf
        @include('pencari.form')
        <div class="flex justify-end gap-3 mt-8"><a href="{{ route('user.dashboard') }}" class="border rounded-lg px-5 py-3">Batal</a><button class="bg-blue-600 text-white rounded-lg px-6 py-3 font-semibold">Simpan Pendaftaran</button></div>
    </form>
</div>
@endsection
