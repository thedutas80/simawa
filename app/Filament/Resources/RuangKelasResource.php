<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RuangKelasResource\Pages;
use App\Models\RuangKelas;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RuangKelasResource extends Resource
{
    protected static ?string $model = RuangKelas::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationGroup = 'Data Akademik';

    protected static ?string $modelLabel = 'Ruang Kelas';

    protected static ?string $pluralModelLabel = 'Ruang Kelas';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Ruang Kelas')
                ->schema([
                    Forms\Components\TextInput::make('kode_ruang')
                        ->label('Kode Ruang')
                        ->required()
                        ->maxLength(20)
                        ->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('nama_ruang')
                        ->label('Nama Ruang')
                        ->required()
                        ->maxLength(80),
                    Forms\Components\TextInput::make('kapasitas')
                        ->label('Kapasitas')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(500)
                        ->default(40)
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
                Tables\Columns\TextColumn::make('kode_ruang')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama_ruang')
                    ->label('Nama Ruang')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('kapasitas')
                    ->label('Kapasitas')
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
            ->defaultSort('kode_ruang');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRuangKelas::route('/'),
            'create' => Pages\CreateRuangKelas::route('/create'),
            'edit' => Pages\EditRuangKelas::route('/{record}/edit'),
        ];
    }
}
