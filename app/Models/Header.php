<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Header extends Model
{
    protected $table = 'tbl_header';
    protected $fillable = [
        'nama_organisasi',
        'nama_universitas',
        'judul_header',
        'deskripsi_header',
        'gambar_header',
        'gambar_profil',
        'status',
    ];
}
