<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Krs;
use App\Services\KrsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class KrsController extends Controller
{
    public function cetak(Request $request, Krs $krs, KrsService $krsService): View|Response
    {
        $krs->load($krsService->detailRelations());
        $mahasiswa = $krs->mahasiswa;
        $activeYear = $krs->tahunAkademik;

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
            'backUrl' => route('filament.admin.resources.krs.index'),
        ];

        if ($request->boolean('download')) {
            return Pdf::loadView('pdf.krs', $viewData + ['preview' => false])
                ->setPaper('a4', 'portrait')
                ->download("KRS-{$mahasiswa->nim}-{$activeYear->semester}.pdf");
        }

        return view('pdf.krs', $viewData);
    }
}
