<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TahunAkademik extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saving(function (TahunAkademik $tahunAkademik): void {
            if (! $tahunAkademik->is_active) {
                return;
            }

            $query = static::where('is_active', true);

            if ($tahunAkademik->exists) {
                $query->whereKeyNot($tahunAkademik->getKey());
            }

            $query->update(['is_active' => false]);
        });
    }

    protected $fillable = [
        'tahun_akademik',
        'semester',
        'is_active',
        'batas_sks',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'batas_sks' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function jadwalKuliahs(): HasMany
    {
        return $this->hasMany(JadwalKuliah::class);
    }

    public function krs(): HasMany
    {
        return $this->hasMany(Krs::class);
    }

    public function getLabelAttribute(): string
    {
        return "{$this->tahun_akademik} - {$this->semester}";
    }
}
