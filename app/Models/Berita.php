<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $table    = 'tbl_berita';
    protected $fillable = [
        'judul_berita',
        'gambar',
        'isi_berita',
        'penulis',
        'tanggal_publikasi',
        'status',
    ];
}
