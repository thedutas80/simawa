@extends('layouts.mahasiswa')

@section('title', 'Kartu Rencana Studi')
@section('eyebrow', 'Perencanaan Studi')
@section('heading', 'Kartu Rencana Studi')

@section('content')
    <div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">Periode Akademik</p>
            <p class="mt-2 text-lg font-bold text-brand-950">{{ $activeYear?->tahun_akademik ?? '-' }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $activeYear?->semester ?? 'Belum ada periode aktif' }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">Mata Kuliah Dipilih</p>
            <p id="selectedCount" class="mt-2 text-lg font-bold text-brand-950">0</p>
            <p class="mt-1 text-xs text-slate-500">Dari daftar mata kuliah tersedia</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">Total SKS</p>
            <p class="mt-2 text-lg font-bold text-brand-950"><span id="totalSks">0</span> <span class="text-sm font-medium text-slate-400">/ {{ $activeYear?->batas_sks ?? 24 }} SKS</span></p>
            <p class="mt-1 text-xs text-slate-500">Batas maksimal semester ini</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">Status KRS</p>
            @if ($krs)
                <p class="mt-2 text-lg font-bold text-emerald-600">Tersimpan</p>
                <p class="mt-1 text-xs text-slate-500">Terakhir diperbarui {{ $krs->updated_at->translatedFormat('d M Y H:i') }}</p>
            @else
                <p class="mt-2 text-lg font-bold text-amber-600">Belum disimpan</p>
                <p class="mt-1 text-xs text-slate-500">Pilih mata kuliah lalu simpan</p>
            @endif
        </div>
    </div>

    @if (! $activeYear)
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-8 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-100 text-amber-600">
                <x-heroicon-o-exclamation-triangle class="h-6 w-6"/>
            </div>
            <h2 class="mt-4 text-base font-bold text-amber-800">Belum ada periode akademik aktif</h2>
            <p class="mt-1 text-sm text-amber-700">Pengambilan KRS belum dapat dilakukan. Hubungi administrator untuk mengaktifkan tahun akademik.</p>
        </div>
    @elseif ($schedules->isEmpty())
        <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                <x-heroicon-o-book-open class="h-6 w-6"/>
            </div>
            <h2 class="mt-4 text-base font-bold text-brand-950">Belum ada mata kuliah tersedia</h2>
            <p class="mt-1 text-sm text-slate-500">Administrator belum menambahkan jadwal untuk program studi Anda pada periode ini.</p>
        </div>
    @else
        @if ($errors->any())
            <div class="mb-5 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <x-heroicon-o-exclamation-circle class="mt-0.5 h-5 w-5 shrink-0"/>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        <form id="krsForm" method="POST" action="{{ route('mahasiswa.krs.store') }}" class="space-y-5">
            @csrf
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-brand-950">Mata Kuliah Tersedia</h2>
                        <p class="mt-1 text-xs text-slate-500">Centang mata kuliah yang ingin diambil. Sistem akan memvalidasi bentrok jadwal dan batas SKS.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        @if ($krs)
                            <a href="{{ route('mahasiswa.krs.cetak') }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50">
                                <x-heroicon-o-printer class="h-4 w-4"/> Cetak KRS
                            </a>
                        @endif
                        <button type="button" id="saveButton" class="inline-flex items-center gap-2 rounded-xl bg-brand-950 px-4 py-2 text-xs font-bold text-white transition hover:bg-brand-800 disabled:cursor-not-allowed disabled:bg-slate-300">
                            <x-heroicon-o-check class="h-4 w-4"/> Simpan KRS
                        </button>
                    </div>
                </div>

                <div id="formAlert" class="mx-5 mt-4 hidden rounded-xl border px-4 py-3 text-sm"></div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="w-12 px-5 py-3 font-semibold">Pilih</th>
                                <th class="px-4 py-3 font-semibold">Kode</th>
                                <th class="px-4 py-3 font-semibold">Mata Kuliah</th>
                                <th class="px-4 py-3 font-semibold">SKS</th>
                                <th class="px-4 py-3 font-semibold">Dosen Pengampu</th>
                                <th class="px-4 py-3 font-semibold">Hari</th>
                                <th class="px-4 py-3 font-semibold">Jam</th>
                                <th class="px-4 py-3 font-semibold">Ruang</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($schedules as $schedule)
                                <tr id="row-{{ $schedule->id }}" class="transition hover:bg-slate-50/70">
                                    <td class="px-5 py-4">
                                        <input
                                            type="checkbox"
                                            name="jadwal_ids[]"
                                            value="{{ $schedule->id }}"
                                            id="schedule-{{ $schedule->id }}"
                                            class="course-checkbox h-4 w-4 rounded border-slate-300 text-brand-800 focus:ring-brand-500"
                                            data-course-id="{{ $schedule->mata_kuliah_id }}"
                                            data-sks="{{ $schedule->mataKuliah->sks }}"
                                            data-name="{{ $schedule->mataKuliah->nama_mata_kuliah }}"
                                            data-day="{{ $schedule->hari }}"
                                            data-start="{{ substr($schedule->jam_mulai, 0, 5) }}"
                                            data-end="{{ substr($schedule->jam_selesai, 0, 5) }}"
                                            @checked(in_array($schedule->id, $selectedIds, true))
                                        >
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 font-semibold text-brand-950">{{ $schedule->mataKuliah->kode_mata_kuliah }}</td>
                                    <td class="min-w-[220px] px-4 py-4">
                                        <label for="schedule-{{ $schedule->id }}" class="cursor-pointer font-semibold text-slate-800">{{ $schedule->mataKuliah->nama_mata_kuliah }}</label>
                                        <p class="mt-0.5 text-[11px] text-slate-400">Semester rekomendasi {{ $schedule->mataKuliah->semester_rekomendasi }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-slate-600">{{ $schedule->mataKuliah->sks }} SKS</td>
                                    <td class="min-w-[190px] px-4 py-4 text-slate-600">{{ $schedule->dosen->nama_dosen }}</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-slate-600">{{ $schedule->hari }}</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-slate-600">{{ substr($schedule->jam_mulai, 0, 5) }}&ndash;{{ substr($schedule->jam_selesai, 0, 5) }}</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-slate-600">{{ $schedule->ruangKelas->nama_ruang }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col gap-3 border-t border-slate-100 bg-slate-50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="text-xs text-slate-500">
                        <span class="font-bold text-brand-950">{{ $schedules->count() }}</span> jadwal tersedia &middot; Maksimal <span class="font-bold text-brand-950">{{ $activeYear->batas_sks }} SKS</span>
                    </div>
                    <div class="flex items-center gap-4 text-sm">
                        <span class="text-slate-500">Total: <span id="footerTotal" class="font-bold text-brand-950">0 SKS</span></span>
                        <span class="text-slate-500">Mata kuliah: <span id="footerCount" class="font-bold text-brand-950">0</span></span>
                    </div>
                </div>
            </div>
        </form>

        <div id="confirmModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-100 text-brand-800">
                    <x-heroicon-o-clipboard-document-check class="h-6 w-6"/>
                </div>
                <h2 class="mt-4 text-lg font-bold text-brand-950">Simpan KRS?</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-500">Pastikan pilihan mata kuliah sudah benar. KRS yang tersimpan akan memperbarui jadwal kuliah Anda.</p>
                <div class="mt-4 rounded-xl bg-slate-50 p-4 text-sm">
                    <div class="flex justify-between"><span class="text-slate-500">Mata kuliah</span><span id="modalCount" class="font-bold text-brand-950">0</span></div>
                    <div class="mt-2 flex justify-between"><span class="text-slate-500">Total SKS</span><span id="modalTotal" class="font-bold text-brand-950">0 SKS</span></div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" id="cancelSave" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</button>
                    <button type="submit" form="krsForm" class="rounded-xl bg-brand-950 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-brand-800">Ya, Simpan</button>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('krsForm');
        if (! form) return;

        const checkboxes = Array.from(document.querySelectorAll('.course-checkbox'));
        const saveButton = document.getElementById('saveButton');
        const modal = document.getElementById('confirmModal');
        const alertBox = document.getElementById('formAlert');
        const maxSks = Number(@json($activeYear?->batas_sks ?? 24));

        const toMinutes = (time) => {
            const [hour, minute] = time.split(':').map(Number);
            return hour * 60 + minute;
        };

        const update = () => {
            const selected = checkboxes.filter((checkbox) => checkbox.checked);
            const selectedCourses = new Set(selected.map((checkbox) => checkbox.dataset.courseId));
            const totalSks = selected.reduce((total, checkbox) => total + Number(checkbox.dataset.sks), 0);

            checkboxes.forEach((checkbox) => {
                if (! checkbox.checked) {
                    checkbox.disabled = selectedCourses.has(checkbox.dataset.courseId);
                } else {
                    checkbox.disabled = false;
                }
                document.getElementById(`row-${checkbox.value}`)?.classList.remove('bg-red-50', 'bg-amber-50');
            });

            const conflicts = new Set();
            const grouped = {};

            selected.forEach((checkbox) => {
                grouped[checkbox.dataset.day] = grouped[checkbox.dataset.day] || [];
                grouped[checkbox.dataset.day].push(checkbox);
            });

            Object.values(grouped).forEach((items) => {
                items.sort((a, b) => toMinutes(a.dataset.start) - toMinutes(b.dataset.start));
                for (let index = 1; index < items.length; index++) {
                    const previous = items[index - 1];
                    const current = items[index];
                    if (toMinutes(current.dataset.start) < toMinutes(previous.dataset.end)) {
                        conflicts.add(previous.value);
                        conflicts.add(current.value);
                        document.getElementById(`row-${previous.value}`)?.classList.add('bg-red-50');
                        document.getElementById(`row-${current.value}`)?.classList.add('bg-red-50');
                    }
                }
            });

            document.getElementById('selectedCount').textContent = selected.length;
            document.getElementById('totalSks').textContent = totalSks;
            document.getElementById('footerTotal').textContent = `${totalSks} SKS`;
            document.getElementById('footerCount').textContent = selected.length;
            document.getElementById('modalCount').textContent = selected.length;
            document.getElementById('modalTotal').textContent = `${totalSks} SKS`;

            let message = '';
            let blocking = false;

            if (selected.length === 0) {
                message = 'Pilih minimal satu mata kuliah sebelum menyimpan KRS.';
                blocking = true;
            } else if (totalSks > maxSks) {
                message = `Total SKS melebihi batas maksimal ${maxSks} SKS.`;
                blocking = true;
            } else if (conflicts.size > 0) {
                message = 'Terdapat jadwal kuliah yang bentrok. Silakan periksa kembali pilihan Anda.';
                blocking = true;
            }

            if (message) {
                alertBox.textContent = message;
                alertBox.className = 'mx-5 mt-4 rounded-xl border px-4 py-3 text-sm ' + (blocking ? 'border-red-200 bg-red-50 text-red-700' : 'border-amber-200 bg-amber-50 text-amber-700');
                alertBox.classList.remove('hidden');
            } else {
                alertBox.classList.add('hidden');
            }

            saveButton.disabled = blocking;
        };

        checkboxes.forEach((checkbox) => checkbox.addEventListener('change', update));

        saveButton?.addEventListener('click', () => {
            if (saveButton.disabled) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });

        document.getElementById('cancelSave')?.addEventListener('click', () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        });

        modal?.addEventListener('click', (event) => {
            if (event.target === modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        });

        update();
    });
</script>
@endpush
