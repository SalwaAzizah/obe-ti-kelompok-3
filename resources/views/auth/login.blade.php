<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — OBE Teknik Informatika</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }, colors: { indigo: {
            50: '#f8f5fb', 100: '#f0e9f6', 200: '#e1d3ec', 300: '#cbb3de', 400: '#b08ac9', 500: '#9a63b2',
            600: '#81408d', 700: '#6a3374', 800: '#53285c', 900: '#3d1d45', 950: '#2a1230' } } } } };
    </script>
    <style>
        body { background: radial-gradient(60rem 40rem at 10% -10%, #eddcf5 0, transparent 60%), radial-gradient(50rem 36rem at 110% 110%, #e1d3ec 0, transparent 55%), #faf8fc; }
        @keyframes naik { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        .naik { animation: naik .5s ease both; }
        @media (prefers-reduced-motion: reduce) { .naik { animation: none; } * { transition: none !important; } }
    </style>
</head>
<body class="flex min-h-screen flex-col items-center justify-center p-4 font-sans antialiased">
    <main class="naik w-full max-w-sm">
        <div class="mb-6 text-center">
            <img src="{{ asset('img/logo.png') }}" alt="Logo Politeknik Negeri Lhokseumawe" class="mx-auto h-20 w-20 transition duration-300 hover:scale-110 hover:-rotate-3">
            <h1 class="mt-4 text-xl font-bold text-indigo-900">Sistem Informasi CPMK & CPL</h1>
            <p class="mt-1 text-sm text-slate-500">Teknik Informatika · Politeknik Negeri Lhokseumawe</p>
        </div>

        <form method="POST" action="{{ route('login.proses') }}" class="space-y-4 rounded-3xl border border-indigo-100 bg-white/90 p-6 shadow-xl shadow-indigo-100/60 backdrop-blur sm:p-8">
            @csrf
            @error('email')<div class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800" role="alert">✖ {{ $message }}</div>@enderror

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com"
                       class="w-full rounded-xl border border-indigo-100 bg-indigo-50/40 px-4 py-3 text-sm placeholder:text-slate-400 transition hover:border-indigo-300 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-100">
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700" for="password">Kata sandi</label>
                <div class="relative">
                    <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="••••••••"
                           class="w-full rounded-xl border border-indigo-100 bg-indigo-50/40 py-3 pl-4 pr-16 text-sm placeholder:text-slate-400 transition hover:border-indigo-300 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-100">
                    <button type="button" id="lihat" aria-label="Tampilkan kata sandi" aria-pressed="false"
                            class="absolute inset-y-0 right-2 my-auto h-8 rounded-lg px-2 text-xs font-medium text-indigo-700 transition hover:bg-indigo-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400">Lihat</button>
                </div>
            </div>

            <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="ingat" value="1" class="h-4 w-4 rounded accent-indigo-600"> Ingat saya</label>

            <button class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-200 transition duration-150 hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-xl hover:shadow-indigo-200 active:translate-y-0 active:scale-[.98] focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-200">Masuk</button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-400">Jurusan Teknologi Informasi dan Komputer</p>
    </main>
    <script>
        const k = document.getElementById('password'), t = document.getElementById('lihat');
        t.addEventListener('click', () => {
            const tampil = k.type === 'password';
            k.type = tampil ? 'text' : 'password';
            t.textContent = tampil ? 'Sembunyi' : 'Lihat';
            t.setAttribute('aria-pressed', tampil);
            t.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    </script>
</body>
</html>