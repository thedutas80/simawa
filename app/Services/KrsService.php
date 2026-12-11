<?php

namespace App\Services;

use App\Models\JadwalKuliah;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\TahunAkademik;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KrsService
{
    private const DAY_ORDER = [
        'Senin' => 1,
        'Selasa' => 2,
        'Rabu' => 3,
        'Kamis' => 4,
        'Jumat' => 5,
        'Sabtu' => 6,
        'Minggu' => 7,
    ];

    public function activeYear(): ?TahunAkademik
    {
        return TahunAkademik::query()->active()->first();
    }

    public function existingKrs(Mahasiswa $mahasiswa, TahunAkademik $year): ?Krs
    {
        return Krs::query()
            ->with($this->detailRelations())
            ->where('mahasiswa_id', $mahasiswa->id)
            ->where('tahun_akademik_id', $year->id)
            ->first();
    }

    public function availableSchedules(Mahasiswa $mahasiswa, TahunAkademik $year): Collection
    {
        return JadwalKuliah::query()
            ->with(['mataKuliah.programStudi', 'dosen', 'ruangKelas', 'tahunAkademik'])
            ->where('tahun_akademik_id', $year->id)
            ->whereHas('mataKuliah', function ($query) use ($mahasiswa): void {
                $query->where('program_studi_id', $mahasiswa->program_studi_id)
                    ->where('is_active', true);
            })
            ->whereHas('dosen', fn ($query) => $query->where('is_active', true))
            ->whereHas('ruangKelas', fn ($query) => $query->where('is_active', true))
            ->get()
            ->sortBy(fn (JadwalKuliah $schedule) => sprintf(
                '%02d-%s',
                self::DAY_ORDER[$schedule->hari] ?? 9,
                $schedule->jam_mulai,
            ))
            ->values();
    }

    public function save(Mahasiswa $mahasiswa, TahunAkademik $year, array $scheduleIds): Krs
    {
        $scheduleIds = collect($scheduleIds)
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($scheduleIds->isEmpty()) {
            throw ValidationException::withMessages([
                'jadwal_ids' => 'Pilih minimal satu mata kuliah sebelum menyimpan KRS.',
            ]);
        }

        $schedules = JadwalKuliah::query()
            ->with(['mataKuliah', 'dosen', 'ruangKelas'])
            ->whereIn('id', $scheduleIds)
            ->get();

        if ($schedules->count() !== $scheduleIds->count()) {
            throw ValidationException::withMessages([
                'jadwal_ids' => 'Terdapat jadwal kuliah yang tidak valid.',
            ]);
        }

        foreach ($schedules as $schedule) {
            if ((int) $schedule->tahun_akademik_id !== (int) $year->id) {
                throw ValidationException::withMessages([
                    'jadwal_ids' => 'Mata kuliah yang dipilih bukan bagian dari periode akademik aktif.',
                ]);
            }

            if ((int) $schedule->mataKuliah->program_studi_id !== (int) $mahasiswa->program_studi_id) {
                throw ValidationException::withMessages([
                    'jadwal_ids' => 'Mata kuliah yang dipilih tidak tersedia untuk program studi Anda.',
                ]);
            }

            if (! $schedule->mataKuliah->is_active || ! $schedule->dosen->is_active || ! $schedule->ruangKelas->is_active) {
                throw ValidationException::withMessages([
                    'jadwal_ids' => 'Terdapat mata kuliah atau jadwal yang sudah tidak aktif.',
                ]);
            }
        }

        $courses = $schedules->pluck('mataKuliah');
        $duplicateCourses = $courses->pluck('id')->duplicates();

        if ($duplicateCourses->isNotEmpty()) {
            $names = $courses->whereIn('id', $duplicateCourses->all())->pluck('nama_mata_kuliah')->unique()->implode(', ');

            throw ValidationException::withMessages([
                'jadwal_ids' => "Mata kuliah tidak boleh dipilih lebih dari satu kali: {$names}.",
            ]);
        }

        $totalSks = $courses->sum('sks');

        if ($totalSks > $year->batas_sks) {
            throw ValidationException::withMessages([
                'jadwal_ids' => "Total SKS melebihi batas maksimal {$year->batas_sks} SKS.",
            ]);
        }

        $this->validateScheduleConflicts($schedules);

        return DB::transaction(function () use ($mahasiswa, $year, $schedules, $totalSks): Krs {
            $krs = Krs::query()->updateOrCreate(
                [
                    'mahasiswa_id' => $mahasiswa->id,
                    'tahun_akademik_id' => $year->id,
                ],
                ['total_sks' => $totalSks],
            );

            $krs->details()->delete();
            $krs->details()->createMany(
                $schedules->map(fn (JadwalKuliah $schedule) => [
                    'jadwal_kuliah_id' => $schedule->id,
                ])->all(),
            );

            return $krs->fresh($this->detailRelations());
        });
    }

    public function detailRelations(): array
    {
        return [
            'mahasiswa.user',
            'mahasiswa.programStudi',
            'tahunAkademik',
            'details.jadwalKuliah.mataKuliah',
            'details.jadwalKuliah.dosen',
            'details.jadwalKuliah.ruangKelas',
        ];
    }

    private function validateScheduleConflicts(Collection $schedules): void
    {
        $grouped = $schedules->groupBy('hari');

        foreach ($grouped as $day => $daySchedules) {
            $ordered = $daySchedules->sortBy('jam_mulai')->values();

            for ($index = 1; $index < $ordered->count(); $index++) {
                $previous = $ordered[$index - 1];
                $current = $ordered[$index];

                if ($this->toMinutes($current->jam_mulai) < $this->toMinutes($previous->jam_selesai)) {
                    throw ValidationException::withMessages([
                        'jadwal_ids' => "Jadwal bentrok pada hari {$day}: {$previous->mataKuliah->nama_mata_kuliah} dan {$current->mataKuliah->nama_mata_kuliah}.",
                    ]);
                }
            }
        }
    }

    private function toMinutes(string $time): int
    {
        [$hour, $minute] = array_pad(explode(':', $time), 3, '0');

        return ((int) $hour * 60) + (int) $minute;
    }
}
