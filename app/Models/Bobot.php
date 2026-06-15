<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bobot extends Model
{
    public $timestamps = false;

    // Hanya updated_at yang disimpan (di-set manual saat update)
    const UPDATED_AT = 'updated_at';

    protected $fillable = ['penyakit', 'kriteria', 'bobot', 'updated_at'];

    /**
     * Ambil semua bobot, kelompokkan per penyakit → per kriteria.
     * Return: ['diabetes' => ['pola_makan' => 20.60, ...], ...]
     */
    public static function semuaBobot(): array
    {
        return static::all()
            ->groupBy('penyakit')
            ->map(fn($rows) => $rows->pluck('bobot', 'kriteria'))
            ->toArray();
    }
}
