<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = 'tbl_jabatan';
    protected $fillable = [
        'nama_jabatan',
        'keterangan',
    ];
}
