<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIMAWA') | SIMAWA</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-werkudara.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $authUser = auth()->user();
    $authMahasiswa = $authUser?->mahasiswa;
    $initial = strtoupper(substr($authUser?->name ?? 'M', 0, 1));
@endphp
<body class="min-h-screen bg-brand-50" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen lg:pl-72">
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full border-r border-slate-200 bg-white transition-transform duration-300 lg:translate-x-0">
            <div class="flex h-full flex-col">
                <div class="flex h-20 items-center gap-3 border-b border-slate-100 px-6">
                    <img src="{{ asset('images/logo-werkudara.svg') }}" alt="Logo Universitas Werkudara" class="h-10 w-10">
                    <div class="leading-tight">
                        <p class="text-sm font-extrabold tracking-wide text-brand-950">SIMAWA</p>
                        <p class="text-[11px] font-medium text-slate-500">Universitas Werkudara</p>
                    </div>
                </div>

                <div class="px-5 pt-6">
                    <div class="rounded-2xl bg-brand-950 p-4 text-white">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 text-sm font-bold">
                                {{ $initial }}
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold">{{ $authUser?->name }}</p>
                                <p class="truncate text-xs text-white/60">{{ $authMahasiswa?->nim }}</p>
                            </div>
                        </div>
                        <div class="mt-4 border-t border-white/10 pt-3">
                            <p class="text-[11px] uppercase tracking-wider text-white/50">Program Studi</p>
                            <p class="mt-1 truncate text-xs font-medium text-white/90">{{ $authMahasiswa?->programStudi?->nama_prodi ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <nav class="mt-6 flex-1 space-y-1 overflow-y-auto px-3 pb-4 scrollbar-thin">
                    <p class="px-3 pb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Menu Mahasiswa</p>

                    <a href="{{ route('mahasiswa.dashboard') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-brand-100 text-brand-950' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-950' }}">
                        <x-heroicon-o-squares-2x2 class="h-5 w-5 {{ request()->routeIs('mahasiswa.dashboard') ? 'text-brand-800' : 'text-slate-400 group-hover:text-brand-700' }}"/>
                        Dashboard
                    </a>
                    <a href="{{ route('mahasiswa.krs') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('mahasiswa.krs*') ? 'bg-brand-100 text-brand-950' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-950' }}">
                        <x-heroicon-o-document-text class="h-5 w-5 {{ request()->routeIs('mahasiswa.krs*') ? 'text-brand-800' : 'text-slate-400 group-hover:text-brand-700' }}"/>
                        Kartu Rencana Studi
                    </a>
                    <a href="{{ route('mahasiswa.jadwal') }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('mahasiswa.jadwal*') ? 'bg-brand-100 text-brand-950' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-950' }}">
                        <x-heroicon-o-calendar-days class="h-5 w-5 {{ request()->routeIs('mahasiswa.jadwal*') ? 'text-brand-800' : 'text-slate-400 group-hover:text-brand-700' }}"/>
                        Jadwal Kuliah
                    </a>

                    <div class="pt-4">
                        <p class="px-3 pb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Akun</p>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="group flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-red-50 hover:text-red-600">
                                <x-heroicon-o-arrow-left-on-rectangle class="h-5 w-5 text-slate-400 group-hover:text-red-500"/>
                                Logout
                            </button>
                        </form>
                    </div>
                </nav>

                <div class="border-t border-slate-100 p-5">
                    <div class="rounded-xl bg-slate-50 p-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Butuh bantuan?</p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-500">Hubungi helpdesk akademik Universitas Werkudara.</p>
                    </div>
                </div>
            </div>
        </aside>

        <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-slate-900/40 backdrop-blur-sm lg:hidden"></div>

        <div class="flex min-h-screen flex-col">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
                <div class="flex h-20 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <div class="flex min-w-0 items-center gap-3">
                        <button type="button" id="sidebarToggle" class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-600 transition hover:bg-slate-50 lg:hidden" aria-label="Buka menu">
                            <x-heroicon-o-bars-3 class="h-5 w-5"/>
                        </button>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">@yield('eyebrow', 'Dashboard Mahasiswa')</p>
                            <h1 class="truncate text-lg font-bold text-brand-950 sm:text-xl">@yield('heading', 'Dashboard')</h1>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden text-right sm:block">
                            <p class="text-sm font-semibold text-slate-700">{{ $authUser?->name }}</p>
                            <p class="text-xs text-slate-400">{{ $authMahasiswa?->nim }}</p>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-100 text-sm font-bold text-brand-800">
                            {{ $initial }}
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div data-toast class="mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 shadow-sm">
                        <x-heroicon-o-check-circle class="mt-0.5 h-5 w-5 shrink-0"/>
                        <div class="flex-1">{{ session('success') }}</div>
                        <button type="button" data-toast-close class="text-emerald-500 hover:text-emerald-700" aria-label="Tutup">
                            <x-heroicon-o-x-mark class="h-5 w-5"/>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div data-toast class="mb-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 shadow-sm">
                        <x-heroicon-o-exclamation-circle class="mt-0.5 h-5 w-5 shrink-0"/>
                        <div class="flex-1">{{ session('error') }}</div>
                        <button type="button" data-toast-close class="text-red-500 hover:text-red-700" aria-label="Tutup">
                            <x-heroicon-o-x-mark class="h-5 w-5"/>
                        </button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-slate-200 px-4 py-4 text-center text-xs text-slate-400 sm:px-6 lg:px-8">
                &copy; {{ date('Y') }} Universitas Werkudara &middot; SIMAWA
            </footer>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const sidebarToggle = document.getElementById('sidebarToggle');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            sidebarOverlay.classList.remove('hidden');
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
        }

        sidebarToggle?.addEventListener('click', openSidebar);
        sidebarOverlay?.addEventListener('click', closeSidebar);

        document.querySelectorAll('[data-toast-close]').forEach((button) => {
            button.addEventListener('click', () => button.closest('[data-toast]')?.remove());
        });

        window.setTimeout(() => {
            document.querySelectorAll('[data-toast]').forEach((toast) => toast.remove());
        }, 6000);
    </script>
    @stack('scripts')
</body>
</html>
