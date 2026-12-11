<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SIMAWA - Sistem Informasi Mahasiswa Universitas Werkudara">
    <title>SIMAWA | Universitas Werkudara</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-werkudara.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-brand-50">
    <div class="flex min-h-screen flex-col">
        <header class="border-b border-slate-200/70 bg-white/90 backdrop-blur">
            <div class="mx-auto flex h-20 w-full max-w-7xl items-center justify-between px-5 sm:px-8">
                <a href="{{ route('landing') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-werkudara.svg') }}" alt="Logo Universitas Werkudara" class="h-11 w-11">
                    <span class="leading-tight">
                        <span class="block text-sm font-bold uppercase tracking-[0.18em] text-brand-950">Universitas Werkudara</span>
                        <span class="block text-xs font-medium text-slate-500">Sistem Informasi Mahasiswa</span>
                    </span>
                </a>
                <div class="hidden items-center gap-2 rounded-full border border-brand-100 bg-brand-50 px-4 py-2 text-xs font-semibold text-brand-800 sm:flex">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    Layanan akademik terintegrasi
                </div>
            </div>
        </header>

        <main class="flex flex-1 items-center">
            <div class="mx-auto grid w-full max-w-7xl gap-12 px-5 py-12 sm:px-8 lg:grid-cols-[1.15fr_0.85fr] lg:gap-20 lg:py-20">
                <section class="flex flex-col justify-center">
                    <div class="mb-7 inline-flex w-fit items-center gap-2 rounded-full border border-brand-100 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-brand-800 shadow-sm">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                        SIMAWA
                    </div>
                    <h1 class="max-w-2xl text-4xl font-extrabold leading-tight tracking-tight text-brand-950 sm:text-5xl lg:text-6xl">
                        Sistem Informasi<br class="hidden sm:block"> Mahasiswa
                    </h1>
                    <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg">
                        Kelola Kartu Rencana Studi, pantau jadwal perkuliahan, dan akses layanan akademik Universitas Werkudara dalam satu platform yang cepat dan aman.
                    </p>

                    <div class="mt-9 grid max-w-xl gap-4 sm:grid-cols-3">
                        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-brand-100 text-brand-800">
                                <x-heroicon-o-document-text class="h-5 w-5"/>
                            </div>
                            <p class="text-sm font-bold text-brand-950">Isi KRS</p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500">Pilih mata kuliah secara mandiri dan terukur.</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-brand-100 text-brand-800">
                                <x-heroicon-o-calendar-days class="h-5 w-5"/>
                            </div>
                            <p class="text-sm font-bold text-brand-950">Jadwal Kuliah</p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500">Jadwal otomatis mengikuti KRS terakhir.</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-brand-100 text-brand-800">
                                <x-heroicon-o-printer class="h-5 w-5"/>
                            </div>
                            <p class="text-sm font-bold text-brand-950">Cetak KRS</p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500">Unduh dokumen KRS resmi dalam format PDF.</p>
                        </div>
                    </div>
                </section>

                <section class="flex items-center justify-center lg:justify-end">
                    <div class="w-full max-w-md">
                        <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-[0_24px_70px_-30px_rgba(20,38,77,0.35)] sm:p-9">
                            <div class="mb-8">
                                <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-950 text-white">
                                    <x-heroicon-o-lock-closed class="h-6 w-6"/>
                                </div>
                                <h2 class="text-2xl font-bold text-brand-950">Masuk ke SIMAWA</h2>
                                <p class="mt-2 text-sm leading-relaxed text-slate-500">Gunakan NIM dan kata sandi akun mahasiswa Anda.</p>
                            </div>

                            @if (session('status'))
                                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                                    {{ session('status') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                                @csrf
                                <div>
                                    <label for="username" class="mb-2 block text-sm font-semibold text-slate-700">NIM</label>
                                    <div class="relative">
                                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                            <x-heroicon-o-identification class="h-5 w-5"/>
                                        </span>
                                        <input
                                            id="username"
                                            name="username"
                                            type="text"
                                            inputmode="numeric"
                                            value="{{ old('username') }}"
                                            placeholder="Contoh: 2026010001"
                                            autocomplete="username"
                                            required
                                            autofocus
                                            class="h-12 w-full rounded-xl border border-slate-300 bg-white pl-12 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('username') border-red-300 @enderror"
                                        >
                                    </div>
                                </div>

                                <div>
                                    <div class="mb-2 flex items-center justify-between">
                                        <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                                    </div>
                                    <div class="relative">
                                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                            <x-heroicon-o-key class="h-5 w-5"/>
                                        </span>
                                        <input
                                            id="password"
                                            name="password"
                                            type="password"
                                            placeholder="Masukkan kata sandi"
                                            autocomplete="current-password"
                                            required
                                            class="h-12 w-full rounded-xl border border-slate-300 bg-white pl-12 pr-12 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 @error('password') border-red-300 @enderror"
                                        >
                                        <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-slate-400 transition hover:text-brand-700" aria-label="Tampilkan kata sandi">
                                            <x-heroicon-o-eye id="iconEye" class="h-5 w-5"/>
                                            <x-heroicon-o-eye-slash id="iconEyeSlash" class="hidden h-5 w-5"/>
                                        </button>
                                    </div>
                                </div>

                                <label class="flex items-center gap-2.5 text-sm text-slate-600">
                                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-brand-800 focus:ring-brand-500">
                                    Ingat saya di perangkat ini
                                </label>

                                <button type="submit" class="flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-brand-950 text-sm font-bold text-white shadow-lg shadow-brand-950/15 transition hover:bg-brand-800 focus:outline-none focus:ring-4 focus:ring-brand-500/25">
                                    <x-heroicon-o-arrow-right-on-rectangle class="h-5 w-5"/>
                                    Masuk
                                </button>
                            </form>

                            <p class="mt-6 text-center text-xs leading-relaxed text-slate-400">
                                Akun mahasiswa dibuat oleh administrator program studi.<br>
                                Hubungi helpdesk akademik jika mengalami kendala.
                            </p>
                        </div>
                    </div>
                </section>
            </div>
        </main>

        <footer class="border-t border-slate-200 bg-white">
            <div class="mx-auto flex w-full max-w-7xl flex-col gap-2 px-5 py-5 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <p>&copy; {{ date('Y') }} Universitas Werkudara. Seluruh hak cipta dilindungi.</p>
                <p>SIMAWA &middot; Sistem Informasi Mahasiswa</p>
            </div>
        </footer>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const iconEye = document.getElementById('iconEye');
        const iconEyeSlash = document.getElementById('iconEyeSlash');

        togglePassword?.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            iconEye.classList.toggle('hidden', isPassword);
            iconEyeSlash.classList.toggle('hidden', ! isPassword);
            togglePassword.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    </script>
</body>
</html>
