<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    protected  $table = 'tbl_profil';
    protected $fillable = [
        'sejarah',
        'visi',
        'misi',
        'tujuan',
        'foto',
        'foto_sejarah',
    ];
}