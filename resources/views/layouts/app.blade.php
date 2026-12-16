<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Dashboard') — OBE Teknik Informatika</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Palet ungu (#81408D dari logo PNL) dan lavender; menggantikan skala "indigo" bawaan.
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }, colors: { indigo: {
            50: '#f8f5fb', 100: '#f0e9f6', 200: '#e1d3ec', 300: '#cbb3de', 400: '#b08ac9', 500: '#9a63b2',
            600: '#81408d', 700: '#6a3374', 800: '#53285c', 900: '#3d1d45', 950: '#2a1230' } } } } };
    </script>
    <style type="text/tailwindcss">
        @layer components {
            .btn { @apply inline-flex items-center justify-center rounded-xl border border-indigo-200 bg-white px-3.5 py-2 text-sm font-medium text-indigo-800 shadow-sm transition duration-150 hover:-translate-y-0.5 hover:border-indigo-300 hover:bg-indigo-50 hover:shadow active:translate-y-0 active:scale-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400; }
            .btn-primary { @apply border-indigo-600 bg-indigo-600 text-white shadow-indigo-200 hover:border-indigo-700 hover:bg-indigo-700; }
            .btn-danger { @apply border-red-200 text-red-700 hover:border-red-300 hover:bg-red-50; }
            .input { @apply w-full rounded-xl border border-indigo-100 bg-white px-3 py-2 text-sm transition hover:border-indigo-300 focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-100 disabled:bg-indigo-50/50 disabled:text-slate-500; }
            .input-err { @apply border-red-500 bg-red-50 focus:ring-red-100; }
            .card { @apply rounded-2xl border border-indigo-100 bg-white p-4 shadow-sm shadow-indigo-100/50 sm:p-5; }
            a.card { @apply transition duration-200 hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg hover:shadow-indigo-100; }
            .th { @apply whitespace-nowrap bg-indigo-50 px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-indigo-800; }
            .td { @apply border-t border-indigo-50 px-3 py-2.5 align-top text-sm; }
            tbody tr { @apply transition-colors duration-150 hover:bg-indigo-50/60; }
            .lbl { @apply mb-1 block text-sm font-medium text-slate-700; }
            .err { @apply mt-1 text-xs text-red-600; }
            .nav { @apply block rounded-xl border-l-4 border-transparent px-3 py-2 text-sm font-medium text-slate-600 transition duration-150 hover:translate-x-0.5 hover:bg-indigo-50 hover:text-indigo-700; }
            .nav-on { @apply border-indigo-600 bg-indigo-50 font-semibold text-indigo-700; }
        }
        @keyframes naik { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
        main > * { animation: naik .35s ease both; }
        main > *:nth-child(2) { animation-delay: .05s; } main > *:nth-child(3) { animation-delay: .1s; }
        main > *:nth-child(4) { animation-delay: .15s; } main > *:nth-child(n+5) { animation-delay: .2s; }
        @media (prefers-reduced-motion: reduce) { main > * { animation: none; } * { transition: none !important; } }
    </style>
</head>
<body class="bg-[#f7f5fb] font-sans text-slate-800 antialiased">
@php
    $u = auth()->user();
    $menu = [['Dashboard', route('dashboard'), 'dashboard', []]];
    if ($u->isAdmin()) {
        $menu[] = ['Data Master', route('master.index', 'pengguna'), 'master.*|kelas.*', [
            ['Pengguna & Dosen', route('master.index', 'pengguna'), 'master.*', 'pengguna'],
            ['Tahun Akademik', route('master.index', 'tahun-akademik'), 'master.*', 'tahun-akademik'],
            ['Kelas Kuliah', route('master.index', 'kelas'), 'kelas.*|master.*', 'kelas'],
            ['CPL', route('master.index', 'cpl'), 'master.*', 'cpl'],
            ['Mata Kuliah', route('master.index', 'mata-kuliah'), 'master.*', 'mata-kuliah'],
            ['Mahasiswa', route('master.index', 'mahasiswa'), 'master.*', 'mahasiswa'],
        ]];
        $menu[] = ['Pemetaan', route('pemetaan.cplmk'), 'pemetaan.*', [
            ['Matriks CPL–Mata Kuliah', route('pemetaan.cplmk'), 'pemetaan.cplmk*', null],
            ['CPMK & Pemetaan CPL', route('pemetaan.cpmk'), 'pemetaan.cpmk*', null],
            ['Bobot Kontribusi CPL', route('pemetaan.bobot'), 'pemetaan.bobot*', null],
        ]];
    }
    if ($u->isDosen()) {
        $menu[] = ['Pemetaan', route('pemetaan.cpmk'), 'pemetaan.*', []];
    }
    if ($u->isAdmin() || $u->isDosen()) {
        $menu[] = ['Input Nilai', route('nilai.index'), 'nilai.*', []];
    }
    $menu[] = ['Hasil CPMK', route('hasil.cpmk'), 'hasil.cpmk', []];
    $menu[] = ['Hasil CPL', route('hasil.cpl'), 'hasil.cpl*|hasil.mahasiswa', []];
    $menu[] = ['Laporan', route('laporan.index'), 'laporan.*', []];
    if ($u->isAdmin()) {
        $menu[] = ['Pengaturan', route('pengaturan.index'), 'pengaturan.*', [
            ['Parameter Penilaian', route('pengaturan.index'), 'pengaturan.index', null],
            ['Riwayat Perubahan', route('pengaturan.riwayat'), 'pengaturan.riwayat', null],
        ]];
    }
    if ($u->isKaprodi()) {
        $menu[] = ['Riwayat Perubahan', route('pengaturan.riwayat'), 'pengaturan.riwayat', []];
    }
    $aktif = fn ($pola) => request()->routeIs(...explode('|', $pola));
@endphp
<div class="min-h-screen md:flex">
    <div id="tirai" class="fixed inset-0 z-20 hidden bg-indigo-950/40 backdrop-blur-sm md:hidden" onclick="menuToggle()"></div>
    <aside id="side" class="fixed inset-y-0 left-0 z-30 hidden w-64 shrink-0 overflow-y-auto border-r border-indigo-100 bg-white p-4 md:sticky md:top-0 md:block md:h-screen">
        <a href="{{ route('dashboard') }}" class="mb-6 flex items-center gap-3 rounded-xl p-1 transition hover:bg-indigo-50">
            <img src="{{ asset('img/logo.png') }}" alt="Logo Politeknik Negeri Lhokseumawe" class="h-11 w-11 shrink-0">
            <span class="leading-tight">
                <span class="block text-sm font-bold text-indigo-900">OBE Teknik Informatika</span>
                <span class="block text-xs text-slate-500">Politeknik Negeri Lhokseumawe</span>
            </span>
        </a>
        <nav class="space-y-1" aria-label="Menu utama">
            @foreach ($menu as [$label, $href, $pola, $anak])
                <a href="{{ $href }}" class="nav {{ $aktif($pola) ? 'nav-on' : '' }}">{{ $label }}</a>
                @if ($anak && $aktif($pola))
                    <div class="ml-4 space-y-0.5 border-l border-indigo-100 pl-3">
                        @foreach ($anak as [$l2, $h2, $p2, $slug])
                            @php $sub = $slug ? (request()->route('slug') === $slug || ($slug === 'kelas' && request()->routeIs('kelas.*'))) : $aktif($p2); @endphp
                            <a href="{{ $h2 }}" class="block rounded-lg px-2 py-1.5 text-xs transition hover:bg-indigo-50 hover:text-indigo-700 {{ $sub ? 'font-semibold text-indigo-700' : 'text-slate-500' }}">{{ $l2 }}</a>
                        @endforeach
                    </div>
                @endif
            @endforeach
        </nav>
    </aside>

    <div class="min-w-0 flex-1">
        <header class="sticky top-0 z-10 flex items-center justify-between border-b border-indigo-100 bg-white/80 px-4 py-3 backdrop-blur">
            <button type="button" class="btn md:hidden" onclick="menuToggle()" aria-label="Buka menu">☰ Menu</button>
            <div class="hidden text-sm font-semibold text-indigo-800 md:block">@yield('judul', 'Dashboard')</div>
            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('akun') }}" class="flex items-center gap-2 rounded-xl px-2 py-1 transition hover:bg-indigo-50">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700">{{ mb_strtoupper(mb_substr($u->nama, 0, 1)) }}</span>
                    <span class="text-left leading-tight"><span class="block font-medium">{{ $u->nama }}</span><span class="block text-xs text-slate-500">{{ $u->namaPeran() }}</span></span>
                </a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn">Keluar</button></form>
            </div>
        </header>

        <main class="mx-auto max-w-7xl space-y-4 p-4 sm:p-6">
            @if (session('sukses'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">✔ {{ session('sukses') }}</div>
            @endif
            @if (session('galat'))
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">✖ {{ session('galat') }}</div>
            @endif
            @if (session('peringatan'))
                <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900" role="alert">
                    <div class="font-semibold">Perlu perhatian:</div>
                    <ul class="list-disc pl-5">@foreach (session('peringatan') as $w)<li>{{ $w }}</li>@endforeach</ul>
                </div>
            @endif
            @if ($errors->any() && ! session('galat'))
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    <div class="font-semibold">Periksa isian berikut:</div>
                    <ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('isi')
        </main>
    </div>
</div>
<script>
    function menuToggle() {
        document.getElementById('side').classList.toggle('hidden');
        document.getElementById('tirai').classList.toggle('hidden');
    }
</script>
@stack('skrip')
</body>
</html>
