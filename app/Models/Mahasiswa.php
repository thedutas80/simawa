<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::deleting(function (Mahasiswa $mahasiswa): void {
            $mahasiswa->user?->delete();
        });
    }

    protected $fillable = [
        'user_id',
        'program_studi_id',
        'nim',
        'angkatan',
        'semester_aktif',
        'total_sks_kumulatif',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'angkatan' => 'integer',
            'semester_aktif' => 'integer',
            'total_sks_kumulatif' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class);
    }

    public function krs(): HasMany
    {
        return $this->hasMany(Krs::class);
    }
}
