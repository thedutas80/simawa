<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\JadwalKuliah;
use App\Models\Mahasiswa;
use App\Services\KrsService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class JadwalKuliahController extends Controller
{
    public function index(Request $request, KrsService $krsService): View
    {
        $user = $request->user()->load('mahasiswa.programStudi');
        /** @var Mahasiswa $mahasiswa */
        $mahasiswa = $user->mahasiswa;
        abort_unless($mahasiswa, 403, 'Data mahasiswa tidak ditemukan.');

        $activeYear = $krsService->activeYear();
        $krs = $activeYear ? $krsService->existingKrs($mahasiswa, $activeYear) : null;

        $schedules = $krs
            ? $krs->details
                ->pluck('jadwalKuliah')
                ->filter()
                ->sortBy(fn (JadwalKuliah $schedule) => sprintf(
                    '%02d-%s',
                    array_search($schedule->hari, ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'], true) + 1,
                    $schedule->jam_mulai,
                ))
                ->values()
            : collect();

        return view('mahasiswa.jadwal', [
            'mahasiswa' => $mahasiswa,
            'activeYear' => $activeYear,
            'krs' => $krs,
            'schedules' => $schedules,
            'schedulesByDay' => $this->groupByDay($schedules),
        ]);
    }

    private function groupByDay(Collection $schedules): array
    {
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        return collect($days)
            ->mapWithKeys(fn (string $day) => [$day => $schedules->where('hari', $day)->values()])
            ->all();
    }
}
