<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RuangPoli extends Model
{
    protected $table = 'ruang_poli';

    protected $fillable = [
        'nama_ruang',
        'jenis_poli',
        'lokasi_gedung',
        'inventaris_alat',
    ];

    public $timestamps = false;
}