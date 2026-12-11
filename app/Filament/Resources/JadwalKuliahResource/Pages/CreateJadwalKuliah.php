<?php

namespace App\Filament\Resources\JadwalKuliahResource\Pages;

use App\Filament\Resources\JadwalKuliahResource;
use Filament\Resources\Pages\CreateRecord;

class CreateJadwalKuliah extends CreateRecord
{
    protected static string $resource = JadwalKuliahResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
