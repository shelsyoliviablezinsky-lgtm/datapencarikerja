<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIAP KERJA | Sistem Informasi Pendaftaran Pelatihan</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>
        * {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        .hero-bg {
            background:
                radial-gradient(circle at 10% 20%, rgba(59,130,246,.16), transparent 30%),
                radial-gradient(circle at 90% 10%, rgba(99,102,241,.14), transparent 28%),
                linear-gradient(135deg, #f8fbff 0%, #eef5ff 50%, #f8faff 100%);
        }

        .grid-bg {
            background-image:
                linear-gradient(rgba(59,130,246,.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59,130,246,.035) 1px, transparent 1px);
            background-size: 32px 32px;
        }

        .glass {
            background: rgba(255,255,255,.82);
            backdrop-filter: blur(18px);
        }

        .soft-shadow {
            box-shadow: 0 25px 70px rgba(15,23,42,.10);
        }

        .card-shadow {
            box-shadow: 0 15px 40px rgba(15,23,42,.07);
        }

        .float-one {
            animation: floatOne 5s ease-in-out infinite;
        }

        .float-two {
            animation: floatTwo 6s ease-in-out infinite;
        }

        @keyframes floatOne {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes floatTwo {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(10px);
            }
        }
    </style>
</head>


<body class="bg-slate-50 text-slate-800">

    <!-- ===================================================== -->
    <!-- NAVBAR -->
    <!-- ===================================================== -->

    <nav class="fixed top-0 left-0 right-0 z-50">

        <div class="max-w-7xl mx-auto px-5 lg:px-8 pt-4">

            <div class="glass border border-white/80 rounded-2xl shadow-lg">

                <div class="h-16 px-5 lg:px-7 flex items-center justify-between">

                    <!-- LOGO -->

                    <a href="{{ route('home') }}"
                       class="flex items-center gap-3">

                        <div class="w-11 h-11 rounded-xl bg-blue-600 flex items-center justify-center shadow-lg shadow-blue-200">

                            <span class="text-xl">
                                💼
                            </span>

                        </div>

                        <div>

                            <div class="font-extrabold text-lg leading-tight text-slate-900">

                                SIAP
                                <span class="text-blue-600">
                                    KERJA
                                </span>

                            </div>

                            <div class="text-[9px] text-slate-400 font-medium">

                                Sistem Informasi Pendaftaran Pelatihan

                            </div>

                        </div>

                    </a>


                    <!-- MENU -->

                    <div class="hidden md:flex items-center gap-8">

                        <a href="#beranda"
                           class="text-sm font-semibold text-blue-600 hover:text-blue-700 transition">

                            Beranda

                        </a>

                        <a href="#alur"
                           class="text-sm text-slate-600 hover:text-blue-600 transition">

                            Alur Pendaftaran

                        </a>

                        <a href="#layanan"
                           class="text-sm text-slate-600 hover:text-blue-600 transition">

                            Layanan

                        </a>

                        <a href="#tentang"
                           class="text-sm text-slate-600 hover:text-blue-600 transition">

                            Tentang

                        </a>

                        <a href="#kontak"
                           class="text-sm text-slate-600 hover:text-blue-600 transition">

                            Kontak

                        </a>

                    </div>


                    <!-- LOGIN -->

                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-blue-200 transition">

                        Masuk

                        <span>
                            →
                        </span>

                    </a>

                </div>

            </div>

        </div>

    </nav>



    <!-- ===================================================== -->
    <!-- HERO -->
    <!-- ===================================================== -->

    <section id="beranda"
             class="hero-bg grid-bg min-h-screen pt-32 pb-20 flex items-center">

        <div class="max-w-7xl mx-auto px-5 lg:px-8 w-full">

            <div class="grid lg:grid-cols-2 gap-14 items-center">


                <!-- LEFT -->

                <div>

                    <div class="inline-flex items-center gap-2 bg-white border border-blue-100 text-blue-600 px-4 py-2 rounded-full text-sm font-semibold shadow-sm">

                        <span class="w-2 h-2 bg-blue-500 rounded-full"></span>

                        Sistem Informasi Pelatihan Pencari Kerja

                    </div>


                    <h1 class="mt-6 text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight text-slate-900">

                        Kelola Pendaftaran

                        <span class="text-blue-600">
                            Lebih Mudah
                        </span>

                        dan Terarah

                    </h1>


                    <p class="mt-6 text-slate-600 text-base lg:text-lg leading-relaxed max-w-xl">

                        <strong>SIAP KERJA</strong> membantu petugas
                        mengelola data pencari kerja dan proses
                        pendaftaran pelatihan secara cepat,
                        terstruktur, dan digital.

                    </p>


                    <!-- BUTTON -->

                    <div class="mt-8 flex flex-col sm:flex-row gap-4">

                        <a href="{{ route('login') }}"
                           class="inline-flex justify-center items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-7 py-4 rounded-xl font-bold shadow-xl shadow-blue-200 transition">

                            Masuk ke Sistem

                            <span>
                                →
                            </span>

                        </a>


                        <a href="#alur"
                           class="inline-flex justify-center items-center gap-2 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 px-7 py-4 rounded-xl font-semibold transition">

                            Lihat Alur

                            <span>
                                ↓
                            </span>

                        </a>

                    </div>


                    <!-- SMALL INFO -->

                    <div class="mt-9 grid grid-cols-3 max-w-lg">

                        <div>

                            <div class="text-2xl font-extrabold text-slate-900">
                                01
                            </div>

                            <div class="text-xs text-slate-500 mt-1">
                                Login Sistem
                            </div>

                        </div>


                        <div class="border-l border-slate-200 pl-5">

                            <div class="text-2xl font-extrabold text-slate-900">
                                02
                            </div>

                            <div class="text-xs text-slate-500 mt-1">
                                Kelola Data
                            </div>

                        </div>


                        <div class="border-l border-slate-200 pl-5">

                            <div class="text-2xl font-extrabold text-slate-900">
                                03
                            </div>

                            <div class="text-xs text-slate-500 mt-1">
                                Cetak Bukti
                            </div>

                        </div>

                    </div>

                </div>



                <!-- RIGHT DASHBOARD PREVIEW -->

                <div class="relative">

                    <!-- BACKGROUND DECOR -->

                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-blue-200/40 rounded-full blur-3xl"></div>

                    <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-indigo-200/40 rounded-full blur-3xl"></div>


                    <!-- MAIN CARD -->

                    <div class="relative bg-white rounded-3xl border border-slate-100 soft-shadow p-5 lg:p-6">

                        <!-- CARD HEADER -->

                        <div class="flex items-center justify-between mb-5">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center">

                                    <span class="text-white">
                                        💼
                                    </span>

                                </div>

                                <div>

                                    <div class="font-bold text-sm text-slate-900">
                                        SIAP KERJA
                                    </div>

                                    <div class="text-[10px] text-slate-400">
                                        Dashboard Petugas
                                    </div>

                                </div>

                            </div>


                            <div class="w-3 h-3 rounded-full bg-emerald-400"></div>

                        </div>


                        <!-- TITLE -->

                        <div class="mb-5">

                            <div class="text-xs text-blue-600 font-semibold">
                                Dashboard
                            </div>

                            <div class="text-xl font-extrabold text-slate-900">
                                Selamat Datang 👋
                            </div>

                        </div>


                        <!-- STATISTICS -->

                        <div class="grid grid-cols-3 gap-3">

                            <div class="bg-blue-50 rounded-2xl p-4">

                                <div class="text-[10px] text-blue-500 font-semibold">
                                    Pendaftar
                                </div>

                                <div class="text-2xl font-extrabold text-slate-900 mt-1">
                                    128
                                </div>

                            </div>


                            <div class="bg-emerald-50 rounded-2xl p-4">

                                <div class="text-[10px] text-emerald-600 font-semibold">
                                    Hari Ini
                                </div>

                                <div class="text-2xl font-extrabold text-slate-900 mt-1">
                                    12
                                </div>

                            </div>


                            <div class="bg-violet-50 rounded-2xl p-4">

                                <div class="text-[10px] text-violet-600 font-semibold">
                                    Pelatihan
                                </div>

                                <div class="text-2xl font-extrabold text-slate-900 mt-1">
                                    05
                                </div>

                            </div>

                        </div>


                        <!-- TABLE -->

                        <div class="mt-5 border border-slate-100 rounded-2xl overflow-hidden">

                            <div class="px-4 py-3 bg-slate-50 border-b border-slate-100">

                                <div class="text-xs font-bold text-slate-700">
                                    Data Pendaftar Terbaru
                                </div>

                            </div>


                            <div class="divide-y divide-slate-100">

                                <div class="px-4 py-3 flex items-center justify-between">

                                    <div>

                                        <div class="text-xs font-semibold text-slate-800">
                                            Siti Aminah
                                        </div>

                                        <div class="text-[9px] text-slate-400">
                                            Pelatihan Menjahit
                                        </div>

                                    </div>

                                    <span class="text-[9px] bg-emerald-50 text-emerald-600 px-2 py-1 rounded-full font-semibold">
                                        Aktif
                                    </span>

                                </div>


                                <div class="px-4 py-3 flex items-center justify-between">

                                    <div>

                                        <div class="text-xs font-semibold text-slate-800">
                                            Budi Santoso
                                        </div>

                                        <div class="text-[9px] text-slate-400">
                                            Pelatihan Komputer
                                        </div>

                                    </div>

                                    <span class="text-[9px] bg-emerald-50 text-emerald-600 px-2 py-1 rounded-full font-semibold">
                                        Aktif
                                    </span>

                                </div>


                                <div class="px-4 py-3 flex items-center justify-between">

                                    <div>

                                        <div class="text-xs font-semibold text-slate-800">
                                            Rina Sari
                                        </div>

                                        <div class="text-[9px] text-slate-400">
                                            Pelatihan Tata Boga
                                        </div>

                                    </div>

                                    <span class="text-[9px] bg-emerald-50 text-emerald-600 px-2 py-1 rounded-full font-semibold">
                                        Aktif
                                    </span>

                                </div>

                            </div>

                        </div>


                        <!-- FLOAT CARD -->

                        <div class="float-one absolute -left-8 bottom-12 hidden sm:block">

                            <div class="bg-white border border-slate-100 rounded-2xl shadow-xl p-4 w-48">

                                <div class="flex items-center gap-3">

                                    <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center">
                                        ✓
                                    </div>

                                    <div>

                                        <div class="text-xs font-bold text-slate-800">
                                            Data Tersimpan
                                        </div>

                                        <div class="text-[9px] text-slate-400">
                                            Pendaftaran berhasil
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <div class="float-two absolute -right-5 top-24 hidden sm:block">

                            <div class="bg-white border border-slate-100 rounded-2xl shadow-xl p-4">

                                <div class="text-[9px] text-slate-400">
                                    Sistem
                                </div>

                                <div class="flex items-center gap-2 mt-1">

                                    <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>

                                    <span class="text-xs font-bold text-slate-700">
                                        Online
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- ===================================================== -->
    <!-- ALUR -->
    <!-- ===================================================== -->

    <section id="alur" class="bg-white py-24">

        <div class="max-w-7xl mx-auto px-5 lg:px-8">

            <div class="text-center max-w-2xl mx-auto">

                <div class="text-blue-600 text-sm font-bold">
                    ALUR SISTEM
                </div>

                <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mt-3">
                    Proses Pendaftaran Terstruktur
                </h2>

                <p class="text-slate-500 mt-4">
                    Semua proses dilakukan secara terarah melalui
                    sistem SIAP KERJA.
                </p>

            </div>


            <div class="grid md:grid-cols-4 gap-5 mt-14">

                <!-- 1 -->

                <div class="relative bg-blue-50 border border-blue-100 rounded-3xl p-6 card-shadow">

                    <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center font-extrabold text-lg">
                        01
                    </div>

                    <h3 class="font-bold text-lg mt-5 text-slate-900">
                        Masuk
                    </h3>

                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                        Petugas masuk menggunakan akun
                        yang telah diberikan.
                    </p>

                </div>


                <!-- 2 -->

                <div class="relative bg-violet-50 border border-violet-100 rounded-3xl p-6 card-shadow">

                    <div class="w-12 h-12 rounded-2xl bg-violet-600 text-white flex items-center justify-center font-extrabold text-lg">
                        02
                    </div>

                    <h3 class="font-bold text-lg mt-5 text-slate-900">
                        Cek NIK
                    </h3>

                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                        Sistem memeriksa apakah NIK
                        sudah pernah terdaftar.
                    </p>

                </div>


                <!-- 3 -->

                <div class="relative bg-indigo-50 border border-indigo-100 rounded-3xl p-6 card-shadow">

                    <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center font-extrabold text-lg">
                        03
                    </div>

                    <h3 class="font-bold text-lg mt-5 text-slate-900">
                        Isi Formulir
                    </h3>

                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                        Data pencari kerja dilengkapi
                        sesuai formulir pendaftaran.
                    </p>

                </div>


                <!-- 4 -->

                <div class="relative bg-emerald-50 border border-emerald-100 rounded-3xl p-6 card-shadow">

                    <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center font-extrabold text-lg">
                        04
                    </div>

                    <h3 class="font-bold text-lg mt-5 text-slate-900">
                        Bukti Pendaftaran
                    </h3>

                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                        Data tersimpan dan bukti
                        pendaftaran dapat dicetak.
                    </p>

                </div>

            </div>

        </div>

    </section>



    <!-- ===================================================== -->
    <!-- LAYANAN -->
    <!-- ===================================================== -->

    <section id="layanan" class="bg-slate-50 py-24">

        <div class="max-w-7xl mx-auto px-5 lg:px-8">

            <div class="text-center">

                <div class="text-blue-600 text-sm font-bold">
                    FITUR UTAMA
                </div>

                <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mt-3">
                    Layanan SIAP KERJA
                </h2>

            </div>


            <div class="grid md:grid-cols-3 gap-6 mt-14">

                <div class="bg-white rounded-3xl p-7 border border-slate-100 card-shadow">

                    <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-2xl">
                        📋
                    </div>

                    <h3 class="text-xl font-bold text-slate-900 mt-6">
                        Data Pendaftar
                    </h3>

                    <p class="text-sm text-slate-500 mt-3 leading-relaxed">
                        Mengelola data pencari kerja yang
                        telah melakukan pendaftaran pelatihan.
                    </p>

                </div>


                <div class="bg-white rounded-3xl p-7 border border-slate-100 card-shadow">

                    <div class="w-14 h-14 rounded-2xl bg-violet-100 flex items-center justify-center text-2xl">
                        🔎
                    </div>

                    <h3 class="text-xl font-bold text-slate-900 mt-6">
                        Pengecekan NIK
                    </h3>

                    <p class="text-sm text-slate-500 mt-3 leading-relaxed">
                        Sistem membantu mencegah
                        pendaftaran ganda berdasarkan NIK.
                    </p>

                </div>


                <div class="bg-white rounded-3xl p-7 border border-slate-100 card-shadow">

                    <div class="w-14 h-14 rounded-2xl bg-emerald-100 flex items-center justify-center text-2xl">
                        📄
                    </div>

                    <h3 class="text-xl font-bold text-slate-900 mt-6">
                        Bukti Pendaftaran
                    </h3>

                    <p class="text-sm text-slate-500 mt-3 leading-relaxed">
                        Pendaftar dapat memperoleh bukti
                        pendaftaran setelah data disimpan.
                    </p>

                </div>

            </div>

        </div>

    </section>



    <!-- ===================================================== -->
    <!-- TENTANG -->
    <!-- ===================================================== -->

    <section id="tentang" class="bg-white py-24">

        <div class="max-w-5xl mx-auto px-5 lg:px-8">

            <div class="bg-slate-950 rounded-[2rem] p-8 lg:p-14 text-white overflow-hidden relative">

                <div class="absolute -top-20 -right-20 w-64 h-64 bg-blue-600/20 rounded-full blur-3xl"></div>

                <div class="relative grid lg:grid-cols-2 gap-10 items-center">

                    <div>

                        <div class="text-blue-400 text-sm font-bold">
                            TENTANG SIAP KERJA
                        </div>

                        <h2 class="text-3xl lg:text-4xl font-extrabold mt-3">
                            Sistem yang dibuat untuk membantu proses pelayanan.
                        </h2>

                    </div>


                    <div>

                        <p class="text-slate-300 leading-relaxed text-sm lg:text-base">
                            SIAP KERJA merupakan sistem informasi
                            yang dirancang untuk membantu pengelolaan
                            pendaftaran pelatihan pencari kerja.
                            Sistem mengatur proses mulai dari
                            pengecekan NIK, pengisian data,
                            penyimpanan pendaftaran, hingga
                            pembuatan bukti pendaftaran.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <!-- ===================================================== -->
    <!-- CTA -->
    <!-- ===================================================== -->

    <section class="bg-blue-600 py-20">

        <div class="max-w-5xl mx-auto px-5 text-center text-white">

            <div class="text-3xl lg:text-4xl font-extrabold">
                Siap mengelola pendaftaran?
            </div>

            <p class="mt-4 text-blue-100">
                Masuk ke sistem untuk mulai mengelola data
                pencari kerja dan pendaftaran pelatihan.
            </p>

            <a href="{{ route('login') }}"
               class="inline-flex items-center gap-2 mt-8 bg-white text-blue-600 hover:bg-blue-50 px-7 py-4 rounded-xl font-bold shadow-xl transition">

                Masuk ke SIAP KERJA

                <span>
                    →
                </span>

            </a>

        </div>

    </section>



    <!-- ===================================================== -->
    <!-- FOOTER -->
    <!-- ===================================================== -->

    <footer id="kontak" class="bg-slate-950 text-white">

        <div class="max-w-7xl mx-auto px-5 lg:px-8 py-12">

            <div class="grid md:grid-cols-3 gap-10">

                <div>

                    <div class="font-extrabold text-xl">

                        SIAP
                        <span class="text-blue-500">
                            KERJA
                        </span>

                    </div>

                    <p class="text-slate-500 text-sm mt-3 leading-relaxed">
                        Sistem Informasi Pendaftaran Pelatihan
                        Pencari Kerja.
                    </p>

                </div>


                <div>

                    <div class="font-bold">
                        Navigasi
                    </div>

                    <div class="flex flex-col gap-2 mt-4 text-sm text-slate-500">

                        <a href="#beranda" class="hover:text-white transition">
                            Beranda
                        </a>

                        <a href="#alur" class="hover:text-white transition">
                            Alur Pendaftaran
                        </a>

                        <a href="#layanan" class="hover:text-white transition">
                            Layanan
                        </a>

                        <a href="#tentang" class="hover:text-white transition">
                            Tentang
                        </a>

                    </div>

                </div>


                <div>

                    <div class="font-bold">
                        Sistem
                    </div>

                    <div class="mt-4 text-sm text-slate-500">

                        <div>
                            Pendaftaran Pelatihan
                        </div>

                        <div class="mt-2">
                            Pengelolaan Data Pencari Kerja
                        </div>

                    </div>

                </div>

            </div>


            <div class="border-t border-slate-800 mt-10 pt-6 text-center text-xs text-slate-600">

                © {{ date('Y') }} SIAP KERJA.
                Sistem Informasi Pendaftaran Pelatihan.

            </div>

        </div>

    </footer>

</body>
</html>