<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    protected  $table = 'tbl_profil';
    protected $fillable = [
        'judul_profil',
        'sejarah',
        'visi',
        'misi',
        'tujuan',
        'identitas',
        'logo',
    ];
}
