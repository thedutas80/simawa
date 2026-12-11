@extends('layouts.mahasiswa')

@section('title', 'Jadwal Kuliah')
@section('eyebrow', 'Jadwal Perkuliahan')
@section('heading', 'Jadwal Kuliah')

@section('content')
    <div class="mb-6 flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-sm font-bold text-brand-950">{{ $activeYear?->tahun_akademik ?? 'Periode belum aktif' }}{{ $activeYear ? ' - '.$activeYear->semester : '' }}</h2>
            <p class="mt-1 text-xs text-slate-500">
                @if ($krs)
                    Jadwal diambil dari KRS terakhir yang disimpan pada {{ $krs->updated_at->translatedFormat('d F Y, H:i') }}.
                @else
                    Jadwal akan tampil setelah Anda menyimpan KRS.
                @endif
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if ($krs)
                <a href="{{ route('mahasiswa.krs.cetak') }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50">
                    <x-heroicon-o-printer class="h-4 w-4"/> Cetak KRS
                </a>
            @endif
            <a href="{{ route('mahasiswa.krs') }}" class="inline-flex items-center gap-2 rounded-xl bg-brand-950 px-4 py-2 text-xs font-bold text-white transition hover:bg-brand-800">
                <x-heroicon-o-pencil-square class="h-4 w-4"/> Kelola KRS
            </a>
        </div>
    </div>

    @if (! $krs || $schedules->isEmpty())
        <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                <x-heroicon-o-calendar-days class="h-7 w-7"/>
            </div>
            <h2 class="mt-5 text-base font-bold text-brand-950">Belum ada jadwal kuliah</h2>
            <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-500">
                @if ($krs)
                    KRS Anda tersimpan, tetapi belum memiliki mata kuliah. Silakan perbarui KRS terlebih dahulu.
                @else
                    Anda belum menyimpan KRS pada periode akademik aktif. Ambil mata kuliah terlebih dahulu untuk melihat jadwal kuliah.
                @endif
            </p>
            <a href="{{ route('mahasiswa.krs') }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-brand-950 px-5 py-3 text-sm font-bold text-white transition hover:bg-brand-800">
                <x-heroicon-o-document-plus class="h-4 w-4"/> Ambil Mata Kuliah
            </a>
        </div>
    @else
        <div class="mb-5 flex items-center justify-between">
            <div class="inline-flex rounded-xl border border-slate-200 bg-white p-1 shadow-sm">
                <button type="button" data-view="table" class="view-toggle rounded-lg bg-brand-950 px-4 py-2 text-xs font-bold text-white transition">Tampilan Tabel</button>
                <button type="button" data-view="weekly" class="view-toggle rounded-lg px-4 py-2 text-xs font-bold text-slate-500 transition hover:text-brand-950">Jadwal Mingguan</button>
            </div>
            <p class="hidden text-xs text-slate-500 sm:block">{{ $schedules->count() }} mata kuliah &middot; {{ $krs->total_sks }} SKS</p>
        </div>

        <section id="tableView" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Hari</th>
                            <th class="px-4 py-3 font-semibold">Jam</th>
                            <th class="px-4 py-3 font-semibold">Kode</th>
                            <th class="px-4 py-3 font-semibold">Mata Kuliah</th>
                            <th class="px-4 py-3 font-semibold">Dosen Pengampu</th>
                            <th class="px-4 py-3 font-semibold">Ruang</th>
                            <th class="px-4 py-3 font-semibold">SKS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($schedules as $schedule)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="rounded-lg bg-brand-100 px-2.5 py-1 text-xs font-bold text-brand-800">{{ $schedule->hari }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 font-semibold text-slate-700">{{ substr($schedule->jam_mulai, 0, 5) }}&ndash;{{ substr($schedule->jam_selesai, 0, 5) }}</td>
                                <td class="whitespace-nowrap px-4 py-4 text-slate-600">{{ $schedule->mataKuliah->kode_mata_kuliah }}</td>
                                <td class="min-w-[220px] px-4 py-4 font-semibold text-brand-950">{{ $schedule->mataKuliah->nama_mata_kuliah }}</td>
                                <td class="min-w-[190px] px-4 py-4 text-slate-600">{{ $schedule->dosen->nama_dosen }}</td>
                                <td class="whitespace-nowrap px-4 py-4 text-slate-600">{{ $schedule->ruangKelas->nama_ruang }}</td>
                                <td class="whitespace-nowrap px-4 py-4 text-slate-600">{{ $schedule->mataKuliah->sks }} SKS</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section id="weeklyView" class="hidden">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($schedulesByDay as $day => $daySchedules)
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50 px-4 py-3">
                            <h3 class="text-sm font-bold text-brand-950">{{ $day }}</h3>
                            <span class="rounded-full bg-white px-2.5 py-0.5 text-[10px] font-bold text-slate-500">{{ $daySchedules->count() }} kelas</span>
                        </div>
                        <div class="space-y-3 p-4">
                            @forelse ($daySchedules as $schedule)
                                <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-3">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-brand-700">{{ substr($schedule->jam_mulai, 0, 5) }}&ndash;{{ substr($schedule->jam_selesai, 0, 5) }}</p>
                                    <p class="mt-1 text-sm font-bold leading-snug text-brand-950">{{ $schedule->mataKuliah->nama_mata_kuliah }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $schedule->mataKuliah->kode_mata_kuliah }} &middot; {{ $schedule->mataKuliah->sks }} SKS</p>
                                    <div class="mt-2 flex items-center gap-1.5 text-[11px] text-slate-500">
                                        <x-heroicon-o-user class="h-3.5 w-3.5"/>
                                        {{ $schedule->dosen->nama_dosen }}
                                    </div>
                                    <div class="mt-1 flex items-center gap-1.5 text-[11px] text-slate-500">
                                        <x-heroicon-o-map-pin class="h-3.5 w-3.5"/>
                                        {{ $schedule->ruangKelas->nama_ruang }}
                                    </div>
                                </div>
                            @empty
                                <p class="py-8 text-center text-xs text-slate-400">Tidak ada kelas.</p>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggles = document.querySelectorAll('.view-toggle');
        const tableView = document.getElementById('tableView');
        const weeklyView = document.getElementById('weeklyView');

        toggles.forEach((toggle) => {
            toggle.addEventListener('click', () => {
                const view = toggle.dataset.view;

                toggles.forEach((item) => {
                    item.classList.remove('bg-brand-950', 'text-white');
                    item.classList.add('text-slate-500');
                });
                toggle.classList.add('bg-brand-950', 'text-white');
                toggle.classList.remove('text-slate-500');

                tableView.classList.toggle('hidden', view !== 'table');
                weeklyView.classList.toggle('hidden', view !== 'weekly');
            });
        });
    });
</script>
@endpush
