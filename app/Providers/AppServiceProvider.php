<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

use App\Models\Header;
use App\Models\Pengurus;
use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\ProgramStudi;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::share([
            'header'   => Header::where('status', 'Aktif')->first(),
            'pengurus' => Pengurus::all(),
            'divisi'   => Divisi::all(),
            'jabatan'  => Jabatan::all(),
            'prodi'    => ProgramStudi::all(),
        ]);
    }
}
