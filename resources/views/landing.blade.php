
@extends('layouts.app')

@section('title', 'Beranda - SIAP KERJA')
@section('page-heading', 'Beranda')

@section('content')

<div class="grid lg:grid-cols-3 gap-6">

    <!-- BAGIAN UTAMA -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm overflow-hidden">

        <div class="bg-gradient-to-r from-blue-800 to-blue-500 p-8 md:p-12 text-white">

            <p class="text-blue-100 font-semibold text-sm mb-3">
                SELAMAT DATANG DI SIAP KERJA
            </p>

            <h1 class="text-3xl md:text-4xl font-bold leading-tight mb-5">
                Tingkatkan Kemampuanmu Melalui Pelatihan Kerja
            </h1>

            <p class="text-blue-50 leading-relaxed mb-7">
                Daftarkan dirimu pada program pelatihan kerja untuk
                mengembangkan keterampilan dan mempersiapkan masa depan
                yang lebih baik.
            </p>

            <div class="flex flex-wrap gap-3">

                <a href="{{ route('ceknik') }}"
                   class="bg-white text-blue-700 px-6 py-3 rounded-lg font-bold hover:bg-blue-50">
                    Mulai Pendaftaran
                </a>

                <a href="{{ route('login') }}"
                   class="border border-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-600">
                    Login Akun
                </a>

            </div>

        </div>

        <div class="p-7">

            <h2 class="text-xl font-bold mb-5">
                Alur Pendaftaran Pelatihan
            </h2>

            <div class="grid sm:grid-cols-2 gap-4">

                <div class="border rounded-xl p-5">
                    <div class="text-2xl mb-3">🔎</div>
                    <h3 class="font-bold mb-2">1. Cek NIK</h3>
                    <p class="text-sm text-slate-500">
                        Periksa apakah NIK sudah pernah digunakan untuk mendaftar.
                    </p>
                </div>

                <div class="border rounded-xl p-5">
                    <div class="text-2xl mb-3">👤</div>
                    <h3 class="font-bold mb-2">2. Buat Akun</h3>
                    <p class="text-sm text-slate-500">
                        Buat akun pencari kerja untuk mengakses pendaftaran.
                    </p>
                </div>

                <div class="border rounded-xl p-5">
                    <div class="text-2xl mb-3">📝</div>
                    <h3 class="font-bold mb-2">3. Isi Formulir</h3>
                    <p class="text-sm text-slate-500">
                        Lengkapi data diri dan pilih bidang pelatihan.
                    </p>
                </div>

                <div class="border rounded-xl p-5">
                    <div class="text-2xl mb-3">📄</div>
                    <h3 class="font-bold mb-2">4. Bukti Pendaftaran</h3>
                    <p class="text-sm text-slate-500">
                        Lihat dan simpan bukti pendaftaran setelah proses selesai.
                    </p>
                </div>

            </div>

        </div>
    </div>

    <!-- BAGIAN SAMPING -->
    <div class="space-y-5">

        <div class="bg-white rounded-2xl shadow-sm p-6">
            <div class="text-3xl mb-3">📢</div>
            <h2 class="font-bold text-lg mb-2">
                Informasi Pelatihan
            </h2>
            <p class="text-sm text-slate-500 leading-relaxed">
                Informasi program dan jadwal pelatihan dapat diperoleh
                melalui petugas penyelenggara.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-6">
            <div class="text-3xl mb-3">👥</div>
            <h2 class="font-bold text-lg mb-2">
                Layanan Pencari Kerja
            </h2>
            <p class="text-sm text-slate-500 mb-4">
                Masuk ke akun untuk memantau proses pendaftaran.
            </p>
            <a href="{{ route('login') }}"
               class="block text-center bg-blue-600 text-white rounded-lg py-3 font-semibold">
                Masuk ke Akun
            </a>
        </div>

        <div class="bg-blue-50 border border-blue-100 rounded-2xl p-6">
            <h2 class="font-bold text-blue-900 mb-2">
                Butuh Bantuan?
            </h2>
            <p class="text-sm text-blue-800">
                Silakan hubungi petugas penyelenggara jika mengalami
                kesulitan saat melakukan pendaftaran.
            </p>
        </div>

    </div>

</div>

@endsection
