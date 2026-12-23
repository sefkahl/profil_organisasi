<?php
      use App\Http\Controllers\AgendaController;
      use App\Http\Controllers\AuthController;
      use App\Http\Controllers\BeritaController;
      use App\Http\Controllers\DashboardController;
      use App\Http\Controllers\DivisiController;
      use App\Http\Controllers\GaleriController;
      use App\Http\Controllers\HakAksesController;
      use App\Http\Controllers\HeaderController;
      use App\Http\Controllers\HomeController;
      use App\Http\Controllers\JabatanController;
      use App\Http\Controllers\LaporanController;
      use App\Http\Controllers\PengurusController;
      use App\Http\Controllers\ProfilController;
      use App\Http\Controllers\ProgramKerjaController;
      use App\Http\Controllers\ProgramStudiController;
      use App\Http\Controllers\SearchController;
      use App\Http\Controllers\UserController;
      use App\Models\Pengurus;
      use Illuminate\Support\Facades\Auth;
      use Illuminate\Support\Facades\Route;
      use Illuminate\View\View;

      Route::get('/sefka', function () {
        Artisan::call('config:clear');
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
        Artisan::call('route:clear');
        Artisan::call('optimize:clear');

        return 'Halaman Berhasil di optimize';
    });
Route::get('/pencarian', [SearchController::class, 'index'])->name('pencarian');    
// LOGIN
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
// DASHBOARD
Route::group(['middleware' => ['auth']], function() {
Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
Route::get('/profil', function () {return view('admin.profil.index');})->name('profil');});
// DATA USER
Route::group(['middleware' => ['auth']], function () {
Route::get('/user', [UserController::class, 'index'])->name('user.index');
Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
Route::post('/user', [UserController::class, 'store'])->name('user.store');
Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');
// HAK AKSES
Route::get('/hak-akses', [HakAksesController::class, 'index'])->name('hak-akses.index');
Route::get('/hak-akses/create', [HakAksesController::class, 'create'])->name('hak-akses.create');
Route::post('/hak-akses', [HakAksesController::class, 'store'])->name('hak-akses.store');
Route::get('/hak-akses/{id}/edit', [HakAksesController::class, 'edit'])->name('hak-akses.edit');
Route::put('/hak-akses/{id}', [HakAksesController::class, 'update'])->name('hak-akses.update');
Route::delete('/hak-akses/{id}', [HakAksesController::class, 'destroy'])->name('hak-akses.destroy');});
// DIVISI
Route::get('/divisi', [DivisiController::class, 'index'])->name('divisi.index');
Route::post('/divisi', [DivisiController::class, 'store'])->name('divisi.store');
Route::get('/divisi/create',[DivisiController::class, 'create'])->name('divisi.create');
Route::get('/divisi/{id}/edit', [DivisiController::class, 'edit'])->name('divisi.edit');
Route::put('/divisi/{id}', [DivisiController::class, 'update'])->name('divisi.update');
Route::delete('/divisi/{id}', [DivisiController::class, 'destroy'])->name('divisi.destroy');
// PROGRAM STUDI
Route::get('/programstudi', [ProgramStudiController::class, 'index'])->name('programstudi.index');
Route::post('/programstudi', [ProgramStudiController::class,'store'])->name('programstudi.store');
Route::get('/programstudi/create', [ProgramStudiController::class, 'create'])->name('programstudi.create');
Route::get('/programstudi/{id}/edit', [ProgramStudiController::class, 'edit'])->name('programstudi.edit');
Route::put('/programstudi/{id}', [ProgramStudiController::class, 'update'])->name('programstudi.update');
Route::delete('/programstudi/{id}', [ProgramStudiController::class,'destroy'])->name('programstudi.destroy');
// JABATAN
Route::get('/jabatan', [JabatanController::class, 'index'])->name('jabatan.index');
Route::post('/jabatan', [JabatanController::class,'store'])->name('jabatan.store');
Route::get('/jabatan/create', [JabatanController::class, 'create'])->name('jabatan.create');
Route::get('/jabatan/{id}/edit', [JabatanController::class, 'edit'])->name('jabatan.edit');
Route::put('/jabatan/{id}', [JabatanController::class, 'update'])->name('jabatan.update');
Route::delete('/jabatan/{id}', [JabatanController::class,'destroy'])->name('jabatan.destroy');
// PENGURUS
Route::get('/pengurus', [PengurusController::class,'index'])->name('pengurus.index');
Route::post('/pengurus', [PengurusController::class, 'store'])->name('pengurus.store');
Route::get('/pengurus/create', [PengurusController::class, 'create'])->name('pengurus.create');
Route::get('/pengurus/{id}/edit', [PengurusController::class, 'edit'])->name('pengurus.edit');
Route::put('/pengurus/{id}', [PengurusController::class, 'update'])->name('pengurus.update');
Route::delete('/pengurus/{id}', [PengurusController::class,'destroy'])->name('pengurus.destroy');
Route::get('/pengurus/cetak', function () { return view('admin.pengurus.cetak'); })->name('pengurus.cetak');
// HEADER
Route::get('/header', [HeaderController::class, 'index'])->name('header.index');
Route::post('/header', [HeaderController::class, 'store'])->name('header.store');
Route::get('/header/create', [HeaderController::class, 'create'])->name('header.create');
Route::get('/header/{id}/edit', [HeaderController::class, 'edit'])->name('header.edit');
Route::put('/header/{id}', [HeaderController::class, 'update'])->name('header.update');
Route::delete('/header/{id}', [HeaderController::class, 'destroy'])->name('header.destroy');
// FRONTEND
Route::get('/', [HomeController::class, 'frontend'])->name('beranda');
Route::get('/tentang_kami', function () {return view('frontend.tentang_kami');})->name('tentang_kami');
Route::get('/kontak', function () {return view('frontend.kontak');})->name('kontak');
Route::get('/proker', function () {return view('frontend.program-kerja');})->name('proker');
Route::get('/kepengurusan', function () {return view('frontend.kepengurusan');})->name('kepengurusan');

// BERITA
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::post('/berita', [BeritaController::class, 'store'])->name('berita.store');
Route::get('/berita/create', [BeritaController::class, 'create'])->name('berita.create');
Route::get('/berita/{id}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
Route::put('/berita/{id}', [BeritaController::class, 'update'])->name('berita.update');
Route::delete('/berita/{id}', [BeritaController::class, 'destroy'])->name('berita.destroy');
// PROFIL ORGANISASI
Route::get('/profil-organisasi', [ProfilController::class,'index'])->name('profil-organisasi.index');
Route::post('/profil-organisasi', [ProfilController::class, 'store'])->name('profil-organisasi.store');
Route::get('/profil-organisasi/create', [ProfilController::class, 'create'])->name('profil-organisasi.create');
Route::get('/profil-organisasi/{id}/edit', [ProfilController::class, 'edit'])->name('profil-organisasi.edit');
Route::put('/profil-organisasi/{id}', [ProfilController::class, 'update'])->name('profil-organisasi.update');
Route::delete('/profil-organisasi/{id}', [ProfilController::class, 'destroy'])->name('profil-organisasi.destroy');
// PROGRAM KERJA
Route::get('/program-kerja', [ProgramKerjaController::class,'index'])->name('program-kerja.index');
Route::post('/program-kerja', [ProgramKerjaController::class, 'store'])->name('program-kerja.store');
Route::get('/program-kerja/create', [ProgramKerjaController::class, 'create'])->name('program-kerja.create');
Route::get('/program-kerja/{id}/edit', [ProgramKerjaController::class, 'edit'])->name('program-kerja.edit');
Route::put('/program-kerja/{id}', [ProgramKerjaController::class, 'update'])->name('program-kerja.update');
Route::delete('/program-kerja/{id}', [ProgramKerjaController::class, 'destroy'])->name('program-kerja.destroy');
// GALERI
Route::get('/galeri', [GaleriController::class,'index'])->name('galeri.index');
Route::post('/galeri', [GaleriController::class, 'store'])->name('galeri.store');
Route::get('/galeri/create', [GaleriController::class, 'create'])->name('galeri.create');
Route::get('/galeri/{id}/edit', [GaleriController::class, 'edit'])->name('galeri.edit');
Route::put('/galeri/{id}', [GaleriController::class, 'update'])->name('galeri.update');
Route::delete('/galeri/{id}', [GaleriController::class, 'destroy'])->name('galeri.destroy');
// LAPORAN
Route::middleware(['auth', 'can:laporan'])->group(function () {
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');});
// AGENDA
Route::middleware(['auth', 'can:agenda'])->group(function () {
Route::get('/agenda', [AgendaController::class,'index'])->name('agenda.index');
Route::post('/agenda', [AgendaController::class, 'store'])->name('agenda.store');
Route::get('/agenda/create', [AgendaController::class, 'create'])->name('agenda.create');
Route::get('/agenda/{id}/edit', [AgendaController::class, 'edit'])->name('agenda.edit');
Route::put('/agenda/{id}', [AgendaController::class, 'update'])->name('agenda.update');
Route::delete('/agenda/{id}', [AgendaController::class, 'destroy'])->name('agenda.destroy'); 
Route::get('/agenda/calender', [AgendaController::class, 'calender'])->name('agenda.calender');
 Route::get('/agenda/events', [AgendaController::class, 'events'])->name('agenda.events');
});