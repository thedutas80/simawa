<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KrsResource\Pages;
use App\Models\Krs;
use App\Models\ProgramStudi;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class KrsResource extends Resource
{
    protected static ?string $model = Krs::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Akademik';

    protected static ?string $modelLabel = 'KRS';

    protected static ?string $pluralModelLabel = 'KRS';

    protected static ?int $navigationSort = 1;

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('No.')
                    ->sortable(),
                Tables\Columns\TextColumn::make('mahasiswa.nim')
                    ->label('NIM')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('mahasiswa.user.name')
                    ->label('Nama Mahasiswa')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('mahasiswa.programStudi.nama_prodi')
                    ->label('Program Studi')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tahunAkademik.tahun_akademik')
                    ->label('Tahun Akademik')
                    ->description(fn (Krs $record): string => $record->tahunAkademik->semester)
                    ->sortable(),
                Tables\Columns\TextColumn::make('details_count')
                    ->label('Mata Kuliah')
                    ->counts('details')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('total_sks')
                    ->label('Total SKS')
                    ->badge()
                    ->color('success')
                    ->alignCenter()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tahun_akademik_id')
                    ->label('Tahun Akademik')
                    ->relationship('tahunAkademik', 'tahun_akademik')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('program_studi_id')
                    ->label('Program Studi')
                    ->options(fn (): array => ProgramStudi::query()->orderBy('nama_prodi')->pluck('nama_prodi', 'id')->all())
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            filled($data['value'] ?? null),
                            fn (Builder $query, $programStudiId): Builder => $query->whereHas(
                                'mahasiswa',
                                fn (Builder $query) => $query->where('program_studi_id', $programStudiId),
                            ),
                        );
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('cetak')
                    ->label('Cetak KRS')
                    ->icon('heroicon-o-printer')
                    ->color('gray')
                    ->url(fn (Krs $record): string => route('admin.krs.cetak', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('unduh')
                    ->label('Unduh PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->url(fn (Krs $record): string => route('admin.krs.cetak', ['krs' => $record, 'download' => 1]))
                    ->openUrlInNewTab(),
            ])
            ->defaultSort('updated_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Informasi Mahasiswa')
                ->schema([
                    Infolists\Components\TextEntry::make('mahasiswa.nim')
                        ->label('NIM'),
                    Infolists\Components\TextEntry::make('mahasiswa.user.name')
                        ->label('Nama Mahasiswa'),
                    Infolists\Components\TextEntry::make('mahasiswa.programStudi.nama_prodi')
                        ->label('Program Studi'),
                    Infolists\Components\TextEntry::make('mahasiswa.semester_aktif')
                        ->label('Semester Aktif'),
                    Infolists\Components\TextEntry::make('tahunAkademik.tahun_akademik')
                        ->label('Tahun Akademik'),
                    Infolists\Components\TextEntry::make('tahunAkademik.semester')
                        ->label('Semester'),
                    Infolists\Components\TextEntry::make('total_sks')
                        ->label('Total SKS')
                        ->badge()
                        ->color('success'),
                    Infolists\Components\TextEntry::make('updated_at')
                        ->label('Terakhir Diperbarui')
                        ->dateTime('d M Y H:i'),
                ])
                ->columns(4),
            Infolists\Components\Section::make('Mata Kuliah Yang Diambil')
                ->schema([
                    Infolists\Components\RepeatableEntry::make('details')
                        ->hiddenLabel()
                        ->schema([
                            Infolists\Components\TextEntry::make('jadwalKuliah.mataKuliah.kode_mata_kuliah')
                                ->label('Kode'),
                            Infolists\Components\TextEntry::make('jadwalKuliah.mataKuliah.nama_mata_kuliah')
                                ->label('Mata Kuliah')
                                ->columnSpan(2),
                            Infolists\Components\TextEntry::make('jadwalKuliah.mataKuliah.sks')
                                ->label('SKS')
                                ->badge()
                                ->color('info'),
                            Infolists\Components\TextEntry::make('jadwalKuliah.hari')
                                ->label('Hari'),
                            Infolists\Components\TextEntry::make('jadwalKuliah.jam_mulai')
                                ->label('Mulai')
                                ->formatStateUsing(fn ($state): string => substr((string) $state, 0, 5)),
                            Infolists\Components\TextEntry::make('jadwalKuliah.jam_selesai')
                                ->label('Selesai')
                                ->formatStateUsing(fn ($state): string => substr((string) $state, 0, 5)),
                        ])
                        ->columns(7),
                ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKrs::route('/'),
            'view' => Pages\ViewKrs::route('/{record}'),
        ];
    }
}
