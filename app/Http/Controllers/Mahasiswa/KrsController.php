<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Services\KrsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class KrsController extends Controller
{
    public function index(Request $request, KrsService $krsService): View
    {
        [$mahasiswa, $activeYear] = $this->studentContext($request);
        $krs = $activeYear ? $krsService->existingKrs($mahasiswa, $activeYear) : null;
        $schedules = $activeYear ? $krsService->availableSchedules($mahasiswa, $activeYear) : collect();

        $selectedIds = old(
            'jadwal_ids',
            $krs?->details->pluck('jadwal_kuliah_id')->all() ?? [],
        );

        return view('mahasiswa.krs', [
            'mahasiswa' => $mahasiswa->load('programStudi', 'user'),
            'activeYear' => $activeYear,
            'krs' => $krs,
            'schedules' => $schedules,
            'selectedIds' => array_map('intval', $selectedIds),
        ]);
    }

    public function store(Request $request, KrsService $krsService): RedirectResponse
    {
        [$mahasiswa, $activeYear] = $this->studentContext($request);

        if (! $activeYear) {
            throw ValidationException::withMessages([
                'jadwal_ids' => 'Belum ada periode akademik aktif. Hubungi administrator.',
            ]);
        }

        $validated = $request->validate([
            'jadwal_ids' => ['required', 'array', 'min:1'],
            'jadwal_ids.*' => ['integer'],
        ], [
            'jadwal_ids.required' => 'Pilih minimal satu mata kuliah.',
            'jadwal_ids.min' => 'Pilih minimal satu mata kuliah.',
        ]);

        $krs = $krsService->save($mahasiswa, $activeYear, $validated['jadwal_ids']);

        return redirect()
            ->route('mahasiswa.krs')
            ->with('success', "KRS berhasil disimpan. Total {$krs->total_sks} SKS.")
            ->with('saved_krs_id', $krs->id);
    }

    public function cetak(Request $request, KrsService $krsService): View|Response
    {
        [$mahasiswa, $activeYear] = $this->studentContext($request);

        if (! $activeYear) {
            abort(404, 'Tidak ada periode akademik aktif.');
        }

        $krs = $krsService->existingKrs($mahasiswa, $activeYear);

        if (! $krs || $krs->details->isEmpty()) {
            return redirect()
                ->route('mahasiswa.krs')
                ->with('error', 'Simpan KRS terlebih dahulu sebelum mencetak.');
        }

        return $this->renderDocument($request, $krs, $mahasiswa, $activeYear);
    }

    private function studentContext(Request $request): array
    {
        $user = $request->user()->load('mahasiswa.programStudi');
        /** @var Mahasiswa $mahasiswa */
        $mahasiswa = $user->mahasiswa;
        abort_unless($mahasiswa, 403, 'Data mahasiswa tidak ditemukan.');

        return [$mahasiswa, app(KrsService::class)->activeYear()];
    }

    private function renderDocument(Request $request, $krs, Mahasiswa $mahasiswa, $activeYear): View|Response
    {
        $logoPath = public_path('images/logo-werkudara.svg');
        $logoData = file_exists($logoPath)
            ? 'data:image/svg+xml;base64,'.base64_encode(file_get_contents($logoPath))
            : null;

        $viewData = [
            'krs' => $krs,
            'mahasiswa' => $mahasiswa,
            'activeYear' => $activeYear,
            'logoData' => $logoData,
            'preview' => ! $request->boolean('download'),
        ];

        if ($request->boolean('download')) {
            return Pdf::loadView('pdf.krs', $viewData + ['preview' => false])
                ->setPaper('a4', 'portrait')
                ->download("KRS-{$mahasiswa->nim}-{$activeYear->semester}.pdf");
        }

        return view('pdf.krs', $viewData);
    }
}
