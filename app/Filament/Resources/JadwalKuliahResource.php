<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JadwalKuliahResource\Pages;
use App\Models\JadwalKuliah;
use App\Models\TahunAkademik;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class JadwalKuliahResource extends Resource
{
    protected static ?string $model = JadwalKuliah::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    protected static ?string $navigationGroup = 'Data Akademik';

    protected static ?string $modelLabel = 'Jadwal Kuliah';

    protected static ?string $pluralModelLabel = 'Jadwal Kuliah';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Jadwal')
                ->schema([
                    Forms\Components\Select::make('tahun_akademik_id')
                        ->label('Tahun Akademik')
                        ->relationship('tahunAkademik', 'tahun_akademik')
                        ->getOptionLabelFromRecordUsing(fn (TahunAkademik $record): string => "{$record->tahun_akademik} - {$record->semester}")
                        ->searchable()
                        ->preload()
                        ->required(),
                    Forms\Components\Select::make('mata_kuliah_id')
                        ->label('Mata Kuliah')
                        ->relationship('mataKuliah', 'nama_mata_kuliah')
                        ->getOptionLabelFromRecordUsing(fn ($record): string => "{$record->kode_mata_kuliah} - {$record->nama_mata_kuliah}")
                        ->searchable()
                        ->preload()
                        ->required(),
                    Forms\Components\Select::make('dosen_id')
                        ->label('Dosen Pengampu')
                        ->relationship('dosen', 'nama_dosen')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->rule(function (Get $get, ?JadwalKuliah $record) {
                            return function (string $attribute, $value, \Closure $fail) use ($get, $record): void {
                                $hari = $get('hari');
                                $mulai = self::normalizeTime($get('jam_mulai'));
                                $selesai = self::normalizeTime($get('jam_selesai'));
                                $tahun = $get('tahun_akademik_id');

                                if (blank($hari) || blank($mulai) || blank($selesai) || blank($tahun)) {
                                    return;
                                }

                                $exists = JadwalKuliah::query()
                                    ->where('tahun_akademik_id', $tahun)
                                    ->where('hari', $hari)
                                    ->where('dosen_id', $value)
                                    ->where('jam_mulai', '<', $selesai)
                                    ->where('jam_selesai', '>', $mulai)
                                    ->when($record?->exists, fn (Builder $query) => $query->whereKeyNot($record->getKey()))
                                    ->exists();

                                if ($exists) {
                                    $fail('Dosen sudah memiliki jadwal lain pada hari dan jam tersebut.');
                                }
                            };
                        }),
                    Forms\Components\Select::make('ruang_kelas_id')
                        ->label('Ruang Kelas')
                        ->relationship('ruangKelas', 'nama_ruang')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->rule(function (Get $get, ?JadwalKuliah $record) {
                            return function (string $attribute, $value, \Closure $fail) use ($get, $record): void {
                                $hari = $get('hari');
                                $mulai = self::normalizeTime($get('jam_mulai'));
                                $selesai = self::normalizeTime($get('jam_selesai'));
                                $tahun = $get('tahun_akademik_id');

                                if (blank($hari) || blank($mulai) || blank($selesai) || blank($tahun)) {
                                    return;
                                }

                                $exists = JadwalKuliah::query()
                                    ->where('tahun_akademik_id', $tahun)
                                    ->where('hari', $hari)
                                    ->where('ruang_kelas_id', $value)
                                    ->where('jam_mulai', '<', $selesai)
                                    ->where('jam_selesai', '>', $mulai)
                                    ->when($record?->exists, fn (Builder $query) => $query->whereKeyNot($record->getKey()))
                                    ->exists();

                                if ($exists) {
                                    $fail('Ruang kelas sudah terpakai pada hari dan jam tersebut.');
                                }
                            };
                        }),
                    Forms\Components\Select::make('hari')
                        ->label('Hari')
                        ->options([
                            'Senin' => 'Senin',
                            'Selasa' => 'Selasa',
                            'Rabu' => 'Rabu',
                            'Kamis' => 'Kamis',
                            'Jumat' => 'Jumat',
                            'Sabtu' => 'Sabtu',
                        ])
                        ->native(false)
                        ->required(),
                    Forms\Components\TimePicker::make('jam_mulai')
                        ->label('Jam Mulai')
                        ->seconds(false)
                        ->format('H:i')
                        ->required(),
                    Forms\Components\TimePicker::make('jam_selesai')
                        ->label('Jam Selesai')
                        ->seconds(false)
                        ->format('H:i')
                        ->required()
                        ->rule(function (Get $get) {
                            return function (string $attribute, $value, \Closure $fail) use ($get): void {
                                $mulai = self::normalizeTime($get('jam_mulai'));
                                $selesai = self::normalizeTime($value);

                                if (blank($mulai) || blank($selesai)) {
                                    return;
                                }

                                if ($selesai <= $mulai) {
                                    $fail('Jam selesai harus lebih besar daripada jam mulai.');
                                }
                            };
                        }),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('mataKuliah.nama_mata_kuliah')
                    ->label('Mata Kuliah')
                    ->description(fn (JadwalKuliah $record): string => $record->mataKuliah->kode_mata_kuliah)
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('dosen.nama_dosen')
                    ->label('Dosen')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('ruangKelas.nama_ruang')
                    ->label('Ruang')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tahunAkademik.tahun_akademik')
                    ->label('Tahun Akademik')
                    ->description(fn (JadwalKuliah $record): string => $record->tahunAkademik->semester)
                    ->sortable(),
                Tables\Columns\TextColumn::make('hari')
                    ->label('Hari')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('jam_mulai')
                    ->label('Mulai')
                    ->formatStateUsing(fn ($state): string => self::normalizeTime($state) ?? '-')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('jam_selesai')
                    ->label('Selesai')
                    ->formatStateUsing(fn ($state): string => self::normalizeTime($state) ?? '-')
                    ->alignCenter(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tahun_akademik_id')
                    ->label('Tahun Akademik')
                    ->relationship('tahunAkademik', 'tahun_akademik')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('hari')
                    ->options([
                        'Senin' => 'Senin',
                        'Selasa' => 'Selasa',
                        'Rabu' => 'Rabu',
                        'Kamis' => 'Kamis',
                        'Jumat' => 'Jumat',
                        'Sabtu' => 'Sabtu',
                    ]),
                Tables\Filters\SelectFilter::make('dosen_id')
                    ->label('Dosen')
                    ->relationship('dosen', 'nama_dosen')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('hari');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJadwalKuliahs::route('/'),
            'create' => Pages\CreateJadwalKuliah::route('/create'),
            'edit' => Pages\EditJadwalKuliah::route('/{record}/edit'),
        ];
    }

    private static function normalizeTime(?string $value): ?string
    {
        return filled($value) ? substr($value, 0, 5) : null;
    }
}
