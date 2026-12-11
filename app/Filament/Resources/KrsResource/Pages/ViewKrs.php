<?php

namespace App\Filament\Resources\KrsResource\Pages;

use App\Filament\Resources\KrsResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewKrs extends ViewRecord
{
    protected static string $resource = KrsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('cetak')
                ->label('Cetak KRS')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->url(fn (): string => route('admin.krs.cetak', $this->getRecord()))
                ->openUrlInNewTab(),
            Actions\Action::make('unduh')
                ->label('Unduh PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->url(fn (): string => route('admin.krs.cetak', ['krs' => $this->getRecord(), 'download' => 1]))
                ->openUrlInNewTab(),
        ];
    }
}
