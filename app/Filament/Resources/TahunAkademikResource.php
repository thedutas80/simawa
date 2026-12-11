<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TahunAkademikResource\Pages;
use App\Models\TahunAkademik;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TahunAkademikResource extends Resource
{
    protected static ?string $model = TahunAkademik::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Pengaturan';

    protected static ?string $modelLabel = 'Tahun Akademik';

    protected static ?string $pluralModelLabel = 'Tahun Akademik';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Periode Akademik')
                ->schema([
                    Forms\Components\TextInput::make('tahun_akademik')
                        ->label('Tahun Akademik')
                        ->placeholder('2026/2027')
                        ->required()
                        ->maxLength(20),
                    Forms\Components\Select::make('semester')
                        ->label('Semester')
                        ->options([
                            'Ganjil' => 'Ganjil',
                            'Genap' => 'Genap',
                        ])
                        ->required(),
                    Forms\Components\TextInput::make('batas_sks')
                        ->label('Batas SKS')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(30)
                        ->default(24)
                        ->required(),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Jadikan Periode Aktif')
                        ->helperText('Hanya satu tahun akademik yang dapat aktif. Mengaktifkan periode ini akan menonaktifkan periode lain.')
                        ->inline(false),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tahun_akademik')
                    ->label('Tahun Akademik')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('semester')
                    ->label('Semester')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('batas_sks')
                    ->label('Batas SKS')
                    ->alignCenter()
                    ->sortable(),
                Tables\Columns\TextColumn::make('jadwal_kuliahs_count')
                    ->label('Jadwal')
                    ->counts('jadwalKuliahs')
                    ->alignCenter(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif')
                    ->trueLabel('Aktif')
                    ->falseLabel('Nonaktif')
                    ->placeholder('Semua'),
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
            ->defaultSort('tahun_akademik', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTahunAkademiks::route('/'),
            'create' => Pages\CreateTahunAkademik::route('/create'),
            'edit' => Pages\EditTahunAkademik::route('/{record}/edit'),
        ];
    }
}
