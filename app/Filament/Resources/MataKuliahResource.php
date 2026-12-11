<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MataKuliahResource\Pages;
use App\Models\MataKuliah;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MataKuliahResource extends Resource
{
    protected static ?string $model = MataKuliah::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationGroup = 'Data Akademik';

    protected static ?string $modelLabel = 'Mata Kuliah';

    protected static ?string $pluralModelLabel = 'Mata Kuliah';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Mata Kuliah')
                ->schema([
                    Forms\Components\Select::make('program_studi_id')
                        ->label('Program Studi')
                        ->relationship('programStudi', 'nama_prodi')
                        ->searchable()
                        ->preload()
                        ->required(),
                    Forms\Components\TextInput::make('kode_mata_kuliah')
                        ->label('Kode Mata Kuliah')
                        ->required()
                        ->maxLength(20)
                        ->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('nama_mata_kuliah')
                        ->label('Nama Mata Kuliah')
                        ->required()
                        ->maxLength(120),
                    Forms\Components\TextInput::make('sks')
                        ->label('Jumlah SKS')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(6)
                        ->default(3)
                        ->required(),
                    Forms\Components\TextInput::make('semester_rekomendasi')
                        ->label('Semester Rekomendasi')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(8)
                        ->default(1)
                        ->required(),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Status Aktif')
                        ->default(true)
                        ->inline(false),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode_mata_kuliah')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama_mata_kuliah')
                    ->label('Nama Mata Kuliah')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('programStudi.nama_prodi')
                    ->label('Program Studi')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sks')
                    ->label('SKS')
                    ->alignCenter()
                    ->sortable(),
                Tables\Columns\TextColumn::make('semester_rekomendasi')
                    ->label('Semester')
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
                Tables\Filters\SelectFilter::make('program_studi_id')
                    ->label('Program Studi')
                    ->relationship('programStudi', 'nama_prodi')
                    ->searchable()
                    ->preload(),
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
            ->defaultSort('kode_mata_kuliah');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMataKuliahs::route('/'),
            'create' => Pages\CreateMataKuliah::route('/create'),
            'edit' => Pages\EditMataKuliah::route('/{record}/edit'),
        ];
    }
}
