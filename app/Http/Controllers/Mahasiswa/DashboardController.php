<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Services\KrsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, KrsService $krsService): View
    {
        $user = $request->user()->load('mahasiswa.programStudi');
        /** @var Mahasiswa $mahasiswa */
        $mahasiswa = $user->mahasiswa;
        abort_unless($mahasiswa, 403, 'Data mahasiswa tidak ditemukan.');

        $activeYear = $krsService->activeYear();
        $krs = $activeYear ? $krsService->existingKrs($mahasiswa, $activeYear) : null;

        return view('mahasiswa.dashboard', [
            'mahasiswa' => $mahasiswa,
            'activeYear' => $activeYear,
            'krs' => $krs,
            'totalSksSemester' => $krs?->total_sks ?? 0,
            'jumlahMataKuliah' => $krs?->details->count() ?? 0,
        ]);
    }
}
