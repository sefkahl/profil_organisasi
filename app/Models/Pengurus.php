<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\ProgramStudi;
use App\Models\Divisi;
use App\Models\Jabatan;
class Pengurus extends Model
{
    protected $table = 'tbl_pengurus';

    protected $fillable = [
        'nama_lengkap',
        'nim',
        'foto',
        'program_studi_id',
        'divisi_id',
        'jabatan_id',
        'angkatan',
        'status',
        'no_hp',
        'url_tiktok',
        'url_instagram',
        'url_facebook'
    ];

    // Relasi Program Studi
    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }
    

    // Relasi Divisi
    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }

    // Relasi Jabatan
    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }
    
}