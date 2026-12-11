@extends('layouts.mahasiswa')

@section('title', 'Dashboard Mahasiswa')
@section('eyebrow', 'Dashboard Mahasiswa')
@section('heading')
    Selamat datang, {{ $mahasiswa->user->name }}
@endsection

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">Semester Aktif</p>
                    <p class="mt-2 text-3xl font-extrabold text-brand-950">{{ $mahasiswa->semester_aktif }}</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-100 text-brand-800">
                    <x-heroicon-o-academic-cap class="h-5 w-5"/>
                </div>
            </div>
            <p class="mt-4 text-xs text-slate-500">{{ $activeYear?->tahun_akademik ?? 'Belum ada periode aktif' }} &middot; {{ $activeYear?->semester ?? '-' }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">SKS Kumulatif</p>
                    <p class="mt-2 text-3xl font-extrabold text-brand-950">{{ $mahasiswa->total_sks_kumulatif }}</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <x-heroicon-o-chart-bar class="h-5 w-5"/>
                </div>
            </div>
            <p class="mt-4 text-xs text-slate-500">Total SKS yang telah diselesaikan</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">SKS Semester Ini</p>
                    <p class="mt-2 text-3xl font-extrabold text-brand-950">{{ $totalSksSemester }}</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <x-heroicon-o-book-open class="h-5 w-5"/>
                </div>
            </div>
            <p class="mt-4 text-xs text-slate-500">Batas maksimal {{ $activeYear?->batas_sks ?? 24 }} SKS</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">Mata Kuliah Dipilih</p>
                    <p class="mt-2 text-3xl font-extrabold text-brand-950">{{ $jumlahMataKuliah }}</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                    <x-heroicon-o-list-bullet class="h-5 w-5"/>
                </div>
            </div>
            <p class="mt-4 text-xs text-slate-500">Pada KRS periode aktif</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1.35fr_0.65fr]">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 class="text-sm font-bold text-brand-950">Identitas Akademik</h2>
                    <p class="mt-1 text-xs text-slate-500">Data mahasiswa yang terdaftar pada SIMAWA</p>
                </div>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-emerald-600">{{ $mahasiswa->status }}</span>
            </div>
            <div class="grid gap-px bg-slate-100 sm:grid-cols-2">
                <div class="bg-white px-5 py-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nama Lengkap</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">{{ $mahasiswa->user->name }}</p>
                </div>
                <div class="bg-white px-5 py-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">NIM</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">{{ $mahasiswa->nim }}</p>
                </div>
                <div class="bg-white px-5 py-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Program Studi</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">{{ $mahasiswa->programStudi->nama_prodi }}</p>
                </div>
                <div class="bg-white px-5 py-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tahun Angkatan</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">{{ $mahasiswa->angkatan }}</p>
                </div>
                <div class="bg-white px-5 py-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Semester Aktif</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">{{ $mahasiswa->semester_aktif }}</p>
                </div>
                <div class="bg-white px-5 py-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tahun Akademik</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">{{ $activeYear?->tahun_akademik ?? '-' }} &middot; {{ $activeYear?->semester ?? '-' }}</p>
                </div>
            </div>
        </section>

        <aside class="space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-brand-950">Aksi Cepat</h2>
                <div class="mt-4 space-y-2">
                    <a href="{{ route('mahasiswa.krs') }}" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-950">
                        <span class="flex items-center gap-2"><x-heroicon-o-document-plus class="h-4 w-4 text-brand-700"/> Isi / Perbarui KRS</span>
                        <x-heroicon-o-chevron-right class="h-4 w-4 text-slate-400"/>
                    </a>
                    <a href="{{ route('mahasiswa.jadwal') }}" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-950">
                        <span class="flex items-center gap-2"><x-heroicon-o-calendar-days class="h-4 w-4 text-brand-700"/> Lihat Jadwal Kuliah</span>
                        <x-heroicon-o-chevron-right class="h-4 w-4 text-slate-400"/>
                    </a>
                    @if ($krs)
                        <a href="{{ route('mahasiswa.krs.cetak') }}" target="_blank" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-950">
                            <span class="flex items-center gap-2"><x-heroicon-o-printer class="h-4 w-4 text-brand-700"/> Cetak KRS</span>
                            <x-heroicon-o-chevron-right class="h-4 w-4 text-slate-400"/>
                        </a>
                    @endif
                </div>
            </div>

            <div class="rounded-2xl border border-brand-100 bg-brand-950 p-5 text-white shadow-sm">
                <h2 class="text-sm font-bold">Informasi Akademik</h2>
                <p class="mt-2 text-xs leading-relaxed text-white/70">Pastikan mata kuliah yang dipilih tidak bentrok dan sesuai dengan program studi Anda. Perubahan KRS akan langsung memperbarui jadwal kuliah.</p>
            </div>
        </aside>
    </div>

    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-sm font-bold text-brand-950">Mata Kuliah pada KRS Aktif</h2>
                <p class="mt-1 text-xs text-slate-500">Ringkasan mata kuliah yang telah disimpan</p>
            </div>
            <a href="{{ route('mahasiswa.krs') }}" class="text-xs font-bold text-brand-700 hover:text-brand-950">Kelola KRS</a>
        </div>

        @if ($krs && $krs->details->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Kode</th>
                            <th class="px-5 py-3 font-semibold">Mata Kuliah</th>
                            <th class="px-5 py-3 font-semibold">SKS</th>
                            <th class="px-5 py-3 font-semibold">Jadwal</th>
                            <th class="px-5 py-3 font-semibold">Ruang</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($krs->details as $detail)
                            <tr class="hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-5 py-3 font-semibold text-brand-950">{{ $detail->jadwalKuliah->mataKuliah->kode_mata_kuliah }}</td>
                                <td class="px-5 py-3 text-slate-700">{{ $detail->jadwalKuliah->mataKuliah->nama_mata_kuliah }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-slate-600">{{ $detail->jadwalKuliah->mataKuliah->sks }} SKS</td>
                                <td class="whitespace-nowrap px-5 py-3 text-slate-600">{{ $detail->jadwalKuliah->hari }}, {{ substr($detail->jadwalKuliah->jam_mulai, 0, 5) }}&ndash;{{ substr($detail->jadwalKuliah->jam_selesai, 0, 5) }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-slate-600">{{ $detail->jadwalKuliah->ruangKelas->nama_ruang }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-50">
                        <tr>
                            <td colspan="2" class="px-5 py-3 text-xs font-bold uppercase tracking-wider text-slate-500">Total</td>
                            <td class="px-5 py-3 text-sm font-bold text-brand-950">{{ $krs->total_sks }} SKS</td>
                            <td colspan="2" class="px-5 py-3 text-xs text-slate-500">{{ $krs->details->count() }} mata kuliah</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div class="px-5 py-12 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <x-heroicon-o-document-text class="h-6 w-6"/>
                </div>
                <h3 class="mt-4 text-sm font-bold text-brand-950">Belum ada KRS tersimpan</h3>
                <p class="mt-1 text-xs text-slate-500">Ambil mata kuliah pada periode akademik aktif untuk memulai.</p>
                <a href="{{ route('mahasiswa.krs') }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-brand-950 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-brand-800">
                    <x-heroicon-o-plus class="h-4 w-4"/> Ambil Mata Kuliah
                </a>
            </div>
        @endif
    </section>
@endsection
