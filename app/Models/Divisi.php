<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Divisi extends Model
{
    protected $table = 'tbl_divisi';
    protected $fillable = [
        'nama_divisi',
        'deskripsi',
    ];
}
