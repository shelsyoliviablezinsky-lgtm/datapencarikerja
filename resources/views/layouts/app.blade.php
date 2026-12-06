
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIAP KERJA')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800">

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-slate-900 text-white min-h-screen flex flex-col">

        <div class="px-6 py-6 border-b border-slate-700">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 bg-blue-600 rounded-xl flex items-center justify-center font-bold text-xl">
                    SK
                </div>
                <div>
                    <h1 class="font-bold text-lg">SIAP KERJA</h1>
                    <p class="text-xs text-slate-400">Pendaftaran Pelatihan</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2">

            @guest
                <p class="text-xs text-slate-400 font-semibold px-3 mb-3">
                    MENU UTAMA
                </p>

                <a href="{{ route('landing') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                    🏠 Beranda
                </a>

                <a href="{{ route('login') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                    🔐 Login
                </a>

                @if(Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                        📝 Buat Akun
                    </a>
                @endif

                <a href="{{ route('ceknik') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                    🔎 Cek NIK
                </a>
            @endguest

            @auth
                @if(auth()->user()->role === 'petugas')

                    <p class="text-xs text-slate-400 font-semibold px-3 mb-3">
                        MENU PETUGAS
                    </p>

                    <a href="{{ route('petugas.dashboard') }}"
                       class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                        📊 Dashboard
                    </a>

                    <a href="{{ route('ceknik') }}"
                       class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                        🔎 Cek NIK
                    </a>

                    @if(Route::has('petugas.pencari.index'))
                        <a href="{{ route('petugas.pencari.index') }}"
                           class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                            👥 Data Pendaftar
                        </a>
                    @endif

                @elseif(auth()->user()->role === 'user')

                    <p class="text-xs text-slate-400 font-semibold px-3 mb-3">
                        MENU PENCARI KERJA
                    </p>

                    <a href="{{ route('user.dashboard') }}"
                       class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                        📊 Dashboard
                    </a>

                    <a href="{{ route('ceknik') }}"
                       class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                        🔎 Cek NIK
                    </a>

                    @if(Route::has('user.pencari.create'))
                        <a href="{{ route('user.pencari.create') }}"
                           class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                            📝 Daftar Pelatihan
                        </a>
                    @endif

                @endif
            @endauth

        </nav>

        <div class="p-4 border-t border-slate-700">

            @auth
                <div class="mb-3">
                    <p class="font-semibold text-sm">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-xs text-slate-400">
                        {{ auth()->user()->role === 'petugas' ? 'Petugas' : 'Pencari Kerja' }}
                    </p>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full text-left px-4 py-3 rounded-lg bg-red-600 hover:bg-red-700">
                        ↪ Keluar
                    </button>
                </form>
            @else
                <p class="text-xs text-slate-400">
                    © {{ date('Y') }} SIAP KERJA
                </p>
            @endauth

        </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 min-w-0">

        <header class="bg-white border-b px-6 py-4 flex justify-between items-center">
            <div>
                <h2 class="font-bold text-lg">
                    @yield('page-heading', 'SIAP KERJA')
                </h2>
                <p class="text-xs text-slate-500">
                    Sistem Informasi Pendaftaran Pelatihan
                </p>
            </div>

            @auth
                <span class="text-sm bg-blue-50 text-blue-700 px-3 py-2 rounded-lg">
                    {{ auth()->user()->role === 'petugas' ? 'Petugas' : 'Pencari Kerja' }}
                </span>
            @else
                <a href="{{ route('login') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                    Masuk
                </a>
            @endauth
        </header>

        <section class="p-4 md:p-7">
            @if(session('success'))
                <div class="mb-5 bg-green-100 text-green-800 p-4 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 bg-red-100 text-red-700 p-4 rounded-lg">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </section>

    </main>

</div>

</body>
</html>
