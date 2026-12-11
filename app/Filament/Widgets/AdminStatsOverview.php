<?php

namespace App\Filament\Widgets;

use App\Models\Dosen;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use App\Models\RuangKelas;
use App\Models\TahunAkademik;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $activeYear = TahunAkademik::query()->active()->first();
        $totalMahasiswa = Mahasiswa::query()->count();
        $sudahIsiKrs = $activeYear
            ? Krs::query()->where('tahun_akademik_id', $activeYear->id)->count()
            : 0;
        $belumIsiKrs = max(0, $totalMahasiswa - $sudahIsiKrs);

        return [
            Stat::make('Total Mahasiswa', $totalMahasiswa)
                ->description('Mahasiswa terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->icon('heroicon-o-user-group'),
            Stat::make('Program Studi', ProgramStudi::query()->where('is_active', true)->count())
                ->description('Program studi aktif')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('info')
                ->icon('heroicon-o-academic-cap'),
            Stat::make('Mata Kuliah', MataKuliah::query()->where('is_active', true)->count())
                ->description('Mata kuliah aktif')
                ->descriptionIcon('heroicon-m-book-open')
                ->color('success')
                ->icon('heroicon-o-book-open'),
            Stat::make('Dosen', Dosen::query()->where('is_active', true)->count())
                ->description('Dosen aktif')
                ->descriptionIcon('heroicon-m-identification')
                ->color('warning')
                ->icon('heroicon-o-identification'),
            Stat::make('Ruang Kelas', RuangKelas::query()->where('is_active', true)->count())
                ->description('Ruangan aktif')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('gray')
                ->icon('heroicon-o-building-office-2'),
            Stat::make('Sudah Isi KRS', $sudahIsiKrs)
                ->description($activeYear?->label ?? 'Belum ada periode aktif')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->icon('heroicon-o-clipboard-document-check'),
            Stat::make('Belum Isi KRS', $belumIsiKrs)
                ->description('Pada periode akademik aktif')
                ->descriptionIcon('heroicon-m-clock')
                ->color($belumIsiKrs > 0 ? 'danger' : 'success')
                ->icon('heroicon-o-clock'),
        ];
    }
}
