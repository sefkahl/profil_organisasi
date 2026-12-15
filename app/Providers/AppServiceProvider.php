<?php
namespace App\Providers;

use App\Models\Agenda;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Gate;
use App\Models\Header;
use App\Models\Pengurus;
use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Profil;
use App\Models\ProgramStudi;
use App\Models\ProgramKerja;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::share([
            'header'        => Header::first(),
            'pengurus'       => Pengurus::where('status', 'Aktif')->get(),
            'divisi'        => Divisi::all(),
            'jabatan'       => Jabatan::all(),
            'prodi'         => ProgramStudi::all(),
            'proker'        => ProgramKerja::all(),
            'profil'        => Profil::first(),
            // 'agenda'         => Agenda::first(),
        ]);

        Gate::before(function ($user, $ability) {

            // Periksa role_id pengguna
            if (!$user->role_id || !$user->roleData) {
                return false;
            }

            // Periksa permission berdasarkan Role
            return $user->roleData->permissions()
                ->where('nama_permission', $ability)
                ->where('aksi', 'view')
                ->exists();
        });
    }
}
