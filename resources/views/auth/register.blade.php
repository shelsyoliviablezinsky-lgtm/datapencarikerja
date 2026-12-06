@extends('layouts.app')
@section('title', 'Buat Akun - Siap Kerja')
@section('content')
<div class="max-w-xl mx-auto px-4 py-10">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-7">
        <h1 class="text-2xl font-bold text-slate-900">Buat Akun Pencari Kerja</h1>
        <p class="text-sm text-slate-500 mt-2 mb-6">Buat akun terlebih dahulu sebelum mengisi formulir pendaftaran.</p>
        <form method="POST" action="{{ route('registerproses') }}" class="space-y-4">
            @csrf
            <div><label class="block text-sm font-semibold mb-1">Nama Lengkap</label><input name="name" value="{{ old('name') }}" required class="w-full rounded-lg border px-4 py-3">@error('name')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror</div>
            <div><label class="block text-sm font-semibold mb-1">Username</label><input name="username" value="{{ old('username') }}" required class="w-full rounded-lg border px-4 py-3">@error('username')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror</div>
            <div><label class="block text-sm font-semibold mb-1">Email</label><input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border px-4 py-3">@error('email')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror</div>
            <div><label class="block text-sm font-semibold mb-1">Password (minimal 8 karakter)</label><input type="password" name="password" required class="w-full rounded-lg border px-4 py-3"></div>
            <div><label class="block text-sm font-semibold mb-1">Ulangi Password</label><input type="password" name="password_confirmation" required class="w-full rounded-lg border px-4 py-3"></div>
            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg py-3">Buat Akun</button>
        </form>
        <p class="text-sm text-center mt-5">Sudah punya akun? <a class="text-blue-600 font-semibold" href="{{ route('login') }}">Masuk</a></p>
    </div>
</div>
@endsection
