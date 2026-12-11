<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MahasiswaResource\Pages;
use App\Models\Mahasiswa;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;

class MahasiswaResource extends Resource
{
    protected static ?string $model = Mahasiswa::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Data Mahasiswa';

    protected static ?string $modelLabel = 'Mahasiswa';

    protected static ?string $pluralModelLabel = 'Mahasiswa';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Akun Mahasiswa')
                ->description('Akun digunakan mahasiswa untuk login menggunakan NIM.')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Nama Lengkap')
                        ->required()
                        ->maxLength(120),
                    Forms\Components\TextInput::make('username')
                        ->label('NIM / Username')
                        ->required()
                        ->maxLength(50)
                        ->rule(fn (?Mahasiswa $record) => Rule::unique('users', 'username')->ignore($record?->user_id)),
                    Forms\Components\TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->required()
                        ->maxLength(150)
                        ->rule(fn (?Mahasiswa $record) => Rule::unique('users', 'email')->ignore($record?->user_id)),
                    Forms\Components\TextInput::make('password')
                        ->label('Kata Sandi')
                        ->password()
                        ->revealable()
                        ->required(fn (string $operation): bool => $operation === 'create')
                        ->dehydrated(fn ($state): bool => filled($state))
                        ->helperText(fn (string $operation): string => $operation === 'edit' ? 'Biarkan kosong jika tidak ingin mengubah kata sandi.' : 'Minimal 8 karakter.'),
                ])
                ->columns(2),
            Forms\Components\Section::make('Data Akademik')
                ->schema([
                    Forms\Components\TextInput::make('nim')
                        ->label('Nomor Induk Mahasiswa')
                        ->required()
                        ->maxLength(20)
                        ->unique(ignoreRecord: true),
                    Forms\Components\Select::make('program_studi_id')
                        ->label('Program Studi')
                        ->relationship('programStudi', 'nama_prodi')
                        ->searchable()
                        ->preload()
                        ->required(),
                    Forms\Components\TextInput::make('angkatan')
                        ->label('Tahun Angkatan')
                        ->numeric()
                        ->minValue(2000)
                        ->maxValue((int) date('Y') + 1)
                        ->default((int) date('Y'))
                        ->required(),
                    Forms\Components\TextInput::make('semester_aktif')
                        ->label('Semester Aktif')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(14)
                        ->default(1)
                        ->required(),
                    Forms\Components\TextInput::make('total_sks_kumulatif')
                        ->label('Total SKS Kumulatif')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(200)
                        ->default(0)
                        ->required(),
                    Forms\Components\Select::make('status')
                        ->label('Status Mahasiswa')
                        ->options([
                            'aktif' => 'Aktif',
                            'cuti' => 'Cuti',
                            'lulus' => 'Lulus',
                            'nonaktif' => 'Nonaktif',
                        ])
                        ->default('aktif')
                        ->required(),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nim')
                    ->label('NIM')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('programStudi.nama_prodi')
                    ->label('Program Studi')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('semester_aktif')
                    ->label('Semester')
                    ->alignCenter()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_sks_kumulatif')
                    ->label('SKS Kumulatif')
                    ->alignCenter()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'aktif' => 'success',
                        'cuti' => 'warning',
                        'lulus' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('program_studi_id')
                    ->label('Program Studi')
                    ->relationship('programStudi', 'nama_prodi')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'aktif' => 'Aktif',
                        'cuti' => 'Cuti',
                        'lulus' => 'Lulus',
                        'nonaktif' => 'Nonaktif',
                    ]),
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
            ->defaultSort('nim');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMahasiswas::route('/'),
            'create' => Pages\CreateMahasiswa::route('/create'),
            'edit' => Pages\EditMahasiswa::route('/{record}/edit'),
        ];
    }
}
