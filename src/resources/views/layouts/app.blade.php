<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Desa Digital (Simulasi)</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-100 text-slate-800 antialiased">

    {{-- Pita simulasi --}}
    <div class="bg-amber-400 text-amber-950 text-center text-xs font-semibold py-1.5 px-4 tracking-wide">
        SISTEM SIMULASI UNTUK KEPERLUAN PEMBELAJARAN. Seluruh data fiktif dan surat bukan dokumen resmi.
    </div>

    {{-- Header --}}
    <header class="bg-emerald-900 text-white shadow">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex items-center justify-between gap-4 py-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-amber-400 text-emerald-950 font-bold">DD</span>
                    <span class="leading-tight">
                        <span class="block text-base font-semibold">Desa Digital</span>
                        <span class="block text-xs text-emerald-200">Administrasi Pelayanan Desa (Simulasi)</span>
                    </span>
                </a>

                @auth
                    {{-- Menu layar lebar --}}
                    <div class="hidden md:flex items-center gap-4">
                        <div class="text-right leading-tight">
                            <span class="block text-sm font-medium">{{ auth()->user()->name }}</span>
                            <span class="block text-xs uppercase tracking-wider text-amber-300">{{ auth()->user()->role }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="rounded border border-emerald-600 px-3 py-1.5 text-sm hover:bg-emerald-800">Keluar</button>
                        </form>
                    </div>
                @endauth
            </div>

            @auth
                @php
                    $menu = [['Dashboard', 'dashboard', 'dashboard']];
                    if (auth()->user()->role === 'warga') {
                        $menu[] = ['Permohonan Saya', 'permohonan.index', 'permohonan.*'];
                    }
                    if (auth()->user()->role === 'petugas') {
                        $menu[] = ['Jenis Layanan', 'petugas.layanan.index', 'petugas.layanan.*'];
                        $menu[] = ['Verifikasi Permohonan', 'petugas.permohonan.index', 'petugas.permohonan.*'];
                    }
                @endphp

                {{-- Menu desktop --}}
                <nav class="hidden md:flex gap-1 border-t border-emerald-800 text-sm">
                    @foreach ($menu as [$label, $rute, $pola])
                        <a href="{{ route($rute) }}"
                           class="px-4 py-2.5 border-b-2 {{ request()->routeIs($pola) ? 'border-amber-400 text-white font-semibold' : 'border-transparent text-emerald-100 hover:text-white hover:bg-emerald-800' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>

                {{-- Menu HP --}}
                <details class="md:hidden border-t border-emerald-800 py-2">
                    <summary class="cursor-pointer py-1.5 text-sm font-medium">Menu</summary>
                    <div class="mt-2 flex flex-col gap-1 text-sm">
                        @foreach ($menu as [$label, $rute, $pola])
                            <a href="{{ route($rute) }}"
                               class="rounded px-3 py-2 {{ request()->routeIs($pola) ? 'bg-emerald-800 font-semibold' : 'hover:bg-emerald-800' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                        <div class="mt-2 border-t border-emerald-800 pt-2 px-3 text-xs text-emerald-200">
                            {{ auth()->user()->name }} ({{ auth()->user()->role }})
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="px-3 pb-1">
                            @csrf
                            <button class="mt-1 rounded border border-emerald-600 px-3 py-1.5 text-sm hover:bg-emerald-800">Keluar</button>
                        </form>
                    </div>
                </details>
            @endauth
        </div>
    </header>

    {{-- Konten --}}
    <main class="flex-1 w-full max-w-6xl mx-auto px-4 py-6">
        @if (session('ok'))
            <p class="mb-4 rounded border-l-4 border-emerald-600 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">{{ session('ok') }}</p>
        @endif
        @if (session('gagal'))
            <p class="mb-4 rounded border-l-4 border-red-600 bg-red-50 px-4 py-3 text-sm text-red-900">{{ session('gagal') }}</p>
        @endif

        <div class="rounded-lg bg-white p-5 shadow-sm ring-1 ring-slate-200">
            @yield('content')
        </div>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-300 bg-white py-4 text-center text-xs text-slate-500">
        Desa Digital (Simulasi) &middot; Tugas Besar Pengembangan Aplikasi Website &middot; Tidak untuk penggunaan resmi
    </footer>
</body>
</html>