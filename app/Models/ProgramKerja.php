<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramKerja extends Model
{
    protected $table    = 'tbl_program_kerja';
    protected $fillable = [
        'nama_program',
        'deskripsi',
        'tujuan',
        'tanggal_pelaksanaan',
        'lokasi',
        'status',
    ];
}
