
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk | SIAP KERJA</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        .background {
            background:
                radial-gradient(circle at 10% 20%, rgba(59,130,246,.16), transparent 30%),
                radial-gradient(circle at 90% 10%, rgba(99,102,241,.14), transparent 30%),
                linear-gradient(135deg, #f8fbff, #eef5ff, #f8faff);
        }

        .bg-pattern {
            background-image:
                linear-gradient(rgba(59,130,246,.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59,130,246,.035) 1px, transparent 1px);
            background-size: 32px 32px;
        }

        .login-button {
            position: relative;
            z-index: 10;
            width: 100%;
            padding: 15px;
            margin-top: 28px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            pointer-events: auto;
            transition: .2s;
        }

        .login-button:hover {
            background: #1d4ed8;
        }

        .login-button:active {
            transform: scale(.98);
        }

        input {
            position: relative;
            z-index: 1;
            pointer-events: auto;
        }
    </style>
</head>

<body class="background bg-pattern min-h-screen">

    <!-- HEADER -->
    <header class="px-5 lg:px-10 pt-5">
        <div class="max-w-7xl mx-auto">

            <a href="{{ route('landing') }}"
               class="inline-flex items-center gap-3">

                <div class="w-11 h-11 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-200">
                    <span class="text-xl">💼</span>
                </div>

                <div>
                    <div class="font-extrabold text-lg text-slate-900">
                        SIAP <span class="text-blue-600">KERJA</span>
                    </div>

                    <div class="text-[9px] text-slate-400">
                        Sistem Informasi Pendaftaran Pelatihan
                    </div>
                </div>

            </a>
        </div>
    </header>

    <!-- LOGIN AREA -->
    <main class="min-h-[calc(100vh-90px)] flex items-center justify-center px-5 py-12">

        <div class="w-full max-w-5xl grid lg:grid-cols-2 bg-white rounded-[2rem] overflow-hidden shadow-2xl shadow-slate-200/70 border border-white">

            <!-- LEFT SIDE -->
            <div class="hidden lg:flex bg-blue-600 p-12 text-white flex-col justify-between relative overflow-hidden">

                <div class="absolute -top-24 -right-24 w-72 h-72 bg-white/10 rounded-full pointer-events-none"></div>

                <div class="absolute -bottom-32 -left-32 w-80 h-80 bg-white/10 rounded-full pointer-events-none"></div>

                <div class="relative z-10">

                    <div class="text-blue-100 text-sm font-semibold">
                        SISTEM INFORMASI
                    </div>

                    <h1 class="text-4xl font-extrabold leading-tight mt-3">
                        Kelola Data Pencari Kerja Lebih Mudah.
                    </h1>

                    <p class="text-blue-100 text-sm leading-relaxed mt-5 max-w-sm">
                        SIAP KERJA membantu petugas mengelola pendaftaran pelatihan pencari kerja secara cepat, terstruktur, dan digital.
                    </p>

                </div>

                <!-- MINI FLOW -->
                <div class="relative z-10 space-y-4">

                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center font-bold">
                            01
                        </div>
                        <div>
                            <div class="font-bold text-sm">Login</div>
                            <div class="text-xs text-blue-100">Masuk ke sistem</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center font-bold">
                            02
                        </div>
                        <div>
                            <div class="font-bold text-sm">Kelola Data</div>
                            <div class="text-xs text-blue-100">Pendaftaran pencari kerja</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center font-bold">
                            03
                        </div>
                        <div>
                            <div class="font-bold text-sm">Bukti Pendaftaran</div>
                            <div class="text-xs text-blue-100">Cetak atau kirim WhatsApp</div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="p-7 sm:p-10 lg:p-12">

                <div class="max-w-md mx-auto">

                    <!-- ICON -->
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-2xl mb-6">
                        🔐
                    </div>

                    <div class="text-blue-600 text-sm font-bold">
                        SELAMAT DATANG
                    </div>

                    <h2 class="text-3xl font-extrabold text-slate-900 mt-2">
                        Masuk ke SIAP KERJA
                    </h2>

                    <p class="text-sm text-slate-500 mt-3 leading-relaxed">
                        Silakan masuk menggunakan akun yang sudah terdaftar.
                    </p>

                    <!-- SUCCESS MESSAGE -->
                    @if (session('success'))
                        <div class="mt-6 bg-green-50 border border-green-200 rounded-xl p-4 text-sm text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- ERROR MESSAGE -->
                    @if ($errors->any())
                        <div class="mt-6 bg-red-50 border border-red-100 rounded-xl p-4">
                            <div class="text-sm font-semibold text-red-700">
                                {{ $errors->first() }}
                            </div>
                        </div>
                    @endif

                    <!-- LOGIN FORM -->
                    <form action="{{ route('loginproses') }}"
                          method="POST"
                          class="mt-8">

                        @csrf

                        <!-- USERNAME -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Username
                            </label>

                            <input
                                type="text"
                                name="username"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username"
                                autocomplete="username"
                                required
                                autofocus
                                class="w-full px-4 py-4 rounded-xl border border-slate-200 bg-slate-50 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition"
                            >
                        </div>

                        <!-- PASSWORD -->
                        <div class="mt-5">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                                class="w-full px-4 py-4 rounded-xl border border-slate-200 bg-slate-50 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition"
                            >
                        </div>

                        <!-- LOGIN BUTTON -->
                        <button type="submit" class="login-button">
                            Masuk ke Sistem →
                        </button>

                    </form>

                    <!-- REGISTER LINK -->
                    <p class="text-center text-sm mt-5 text-slate-600">
                        Belum punya akun?
                        <a href="{{ route('register') }}"
                           class="font-semibold text-blue-600 hover:text-blue-800">
                            Buat akun pencari kerja
                        </a>
                    </p>

                    <!-- BACK BUTTON -->
                    <div class="text-center mt-7">
                        <a href="{{ route('landing') }}"
                           class="text-sm text-slate-500 hover:text-blue-600 transition">
                            ← Kembali ke halaman utama
                        </a>
                    </div>

                    <!-- INFO -->
                    <div class="mt-8 bg-slate-50 rounded-2xl p-4 border border-slate-100">

                        <div class="text-xs font-bold text-slate-700">
                            Akses Sistem
                        </div>

                        <div class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                            Gunakan username dan password akun yang sudah terdaftar untuk mengakses sistem.
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </main>

</body>
</html>
