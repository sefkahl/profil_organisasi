<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Berita;
use App\Models\Divisi;
use App\Models\Pengurus;
use App\Models\ProgramKerja;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard() {
        $totalUser          = User::count();
        $totalPengurus      = Pengurus::count();
        $totalProgramKerja  = ProgramKerja::count();
        $totalDivisi        = Divisi::count();
        $totalBerita        = Berita::count(); 
         $agenda = Agenda::orderBy('tanggal_mulai', 'asc')
            ->limit(10)
            ->get();

        return view('dashboard', compact (
            'totalUser',
            'totalPengurus',
            'totalProgramKerja',
            'totalDivisi',
            'totalBerita',
            'agenda'
        ));
    }   
}
