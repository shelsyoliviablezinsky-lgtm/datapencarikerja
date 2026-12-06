<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | SIAP KERJA</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50">

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-72 bg-slate-900 text-white hidden lg:flex flex-col">

        <div class="px-7 py-7 border-b border-slate-700">

            <div class="flex items-center gap-3">

                <div class="w-12 h-12 rounded-2xl bg-blue-600 flex items-center justify-center text-xl">
                    💼
                </div>

                <div>
                    <h1 class="font-bold text-xl">SIAP KERJA</h1>
                    <p class="text-xs text-slate-400">
                        Sistem Informasi Pencari Kerja
                    </p>
                </div>

            </div>

        </div>


        <nav class="flex-1 px-4 py-6 space-y-2">

            <p class="text-xs uppercase text-slate-500 font-semibold px-3 mb-3">
                Menu Utama
            </p>

            <a href="{{ route('admin') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600">
                <span>🏠</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('pencari.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 transition">
                <span>👥</span>
                <span>Data Pencari Kerja</span>
            </a>

            <a href="{{ route('pencari.create') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 transition">
                <span>➕</span>
                <span>Pendaftaran Baru</span>
            </a>

            <div class="pt-5">
                <p class="text-xs uppercase text-slate-500 font-semibold px-3 mb-3">
                    Sistem
                </p>

                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 transition">
                    <span>📊</span>
                    <span>Laporan</span>
                </a>

                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 transition">
                    <span>⚙️</span>
                    <span>Pengaturan</span>
                </a>
            </div>

        </nav>


        <!-- LOGOUT -->
        <div class="p-4 border-t border-slate-700">

            <div class="px-4 py-3 mb-3">
                <p class="text-sm font-semibold">
                    {{ auth()->user()->name }}
                </p>

                <p class="text-xs text-slate-400">
                    Administrator
                </p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-red-500/20 text-red-300 transition">
                    <span>🚪</span>
                    <span>Keluar</span>
                </button>
            </form>

        </div>

    </aside>


    <!-- CONTENT -->
    <main class="flex-1">

        <!-- HEADER -->
        <header class="bg-white border-b border-slate-200 px-6 lg:px-10 py-5">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">
                        Selamat datang kembali 👋
                    </p>

                    <h2 class="text-2xl font-bold text-slate-800">
                        Dashboard Admin
                    </h2>
                </div>

                <div class="hidden sm:flex items-center gap-3">

                    <div class="text-right">
                        <p class="text-sm font-semibold text-slate-700">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-xs text-slate-400">
                            Administrator
                        </p>
                    </div>

                    <div class="w-11 h-11 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                </div>

            </div>

        </header>


        <!-- DASHBOARD -->
        <section class="p-6 lg:p-10">

            <!-- WELCOME CARD -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-3xl p-7 lg:p-9 text-white mb-8">

                <div class="max-w-3xl">

                    <p class="text-blue-100 text-sm mb-2">
                        SISTEM INFORMASI PENDAFTARAN PELATIHAN
                    </p>

                    <h3 class="text-2xl lg:text-3xl font-bold mb-3">
                        Kelola Data Pencari Kerja dengan Mudah
                    </h3>

                    <p class="text-blue-100 text-sm lg:text-base leading-relaxed">
                        Pantau pendaftaran, kelola data pencari kerja,
                        dan siapkan laporan melalui satu sistem terintegrasi.
                    </p>

                    <div class="mt-6">

                        <a href="{{ route('pencari.index') }}"
                           class="inline-flex items-center gap-2 bg-white text-blue-600 px-5 py-3 rounded-xl font-semibold hover:bg-blue-50 transition">

                            Lihat Data Pencari Kerja
                            <span>→</span>

                        </a>

                    </div>

                </div>

            </div>


            <!-- STATISTICS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-500">
                                Total Pencari Kerja
                            </p>

                            <h3 class="text-3xl font-bold text-slate-800 mt-2">
                                {{ \App\Models\PencariKerja::count() }}
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center text-xl">
                            👥
                        </div>

                    </div>

                </div>


                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-500">
                                Pendaftaran Hari Ini
                            </p>

                            <h3 class="text-3xl font-bold text-slate-800 mt-2">
                                {{ \App\Models\PencariKerja::whereDate('tanggal_pengisian', today())->count() }}
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center text-xl">
                            📝
                        </div>

                    </div>

                </div>


                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-500">
                                Pelatihan
                            </p>

                            <h3 class="text-3xl font-bold text-slate-800 mt-2">
                                Aktif
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center text-xl">
                            🎓
                        </div>

                    </div>

                </div>


                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-500">
                                Status Sistem
                            </p>

                            <h3 class="text-3xl font-bold text-emerald-600 mt-2">
                                Online
                            </h3>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center text-xl">
                            ✓
                        </div>

                    </div>

                </div>

            </div>


            <!-- QUICK ACTION -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                <a href="{{ route('pencari.create') }}"
                   class="bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-lg transition">

                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center text-xl mb-4">
                        ➕
                    </div>

                    <h3 class="font-bold text-slate-800 text-lg">
                        Tambah Pendaftaran
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Masukkan data pencari kerja baru ke dalam sistem.
                    </p>

                </a>


                <a href="{{ route('pencari.index') }}"
                   class="bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-lg transition">

                    <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center text-xl mb-4">
                        👥
                    </div>

                    <h3 class="font-bold text-slate-800 text-lg">
                        Kelola Data
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Lihat, cari, edit, dan hapus data pencari kerja.
                    </p>

                </a>


                <div class="bg-white border border-slate-200 rounded-2xl p-6">

                    <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center text-xl mb-4">
                        📊
                    </div>

                    <h3 class="font-bold text-slate-800 text-lg">
                        Laporan
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Fitur laporan akan kita lengkapi pada tahap berikutnya.
                    </p>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>