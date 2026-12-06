@extends('layouts.app')
@section('title', 'Edit Data Pendaftar')
@section('content')
<div class="max-w-5xl mx-auto px-4 py-8"><div class="bg-white rounded-2xl border shadow-sm p-6 md:p-8"><h1 class="text-2xl font-bold mb-6">Edit Data Pencari Kerja</h1><form action="{{ route('petugas.pencari.update', $pencari) }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT') @include('pencari.form', ['pencari' => $pencari])<div class="mt-7 flex justify-end gap-3"><a href="{{ route('petugas.pencari.show', $pencari) }}" class="border rounded-lg px-5 py-3">Batal</a><button class="bg-blue-600 text-white rounded-lg px-6 py-3 font-semibold">Simpan Perubahan</button></div></form></div></div>
@endsection
