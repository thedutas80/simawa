<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataKuliah extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_studi_id',
        'kode_mata_kuliah',
        'nama_mata_kuliah',
        'sks',
        'semester_rekomendasi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sks' => 'integer',
            'semester_rekomendasi' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class);
    }

    public function jadwalKuliahs(): HasMany
    {
        return $this->hasMany(JadwalKuliah::class);
    }
}
