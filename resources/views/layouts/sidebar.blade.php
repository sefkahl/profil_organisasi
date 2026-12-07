<aside class="main-sidebar sidebar-dark-primary">
   <a href="{{ route('dashboard') }}" class="brand-link">
      <img src="{{ asset('template/dist/img/profilauth.png') }}" alt="Logo" class="brand-image img-circle">
      <span class="brand-text text-success">
         SISTEM ORGANISASI
      </span>
   </a>
   <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
         <div class="image">
            <img src="{{ asset('template/dist/img/profil.png') }}" class="img-circle" alt="User Image">
         </div>
         <div class="info">
            <a href="#" class="d-block"> {{ Auth::user()->email }}</a>
         </div>
      </div>
      <nav class="mt-2">
         <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            @can('dashboard')<li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link"><i class="nav-icon fas fa-home"></i>
                  <p>Dashboard</p>
               </a></li>
            @endcan
            @if (Gate::allows('user') || Gate::allows('hak-akses'))
            <li class="nav-item">
               <a href="#" class="nav-link"><i class="nav-icon fas fa-user"></i>
                  <p>Manajemen User<i class="right fas fa-arrow-alt-circle-left"></i></p>
               </a>
               <ul class="nav nav-treeview">
                  @can('user')
                  <li class="nav-item">
                     <a href="{{ route('user.index') }}" class="nav-link">
                        <i class="fas fa-circle nav-icon"></i>
                        <p>Data User</p>
                     </a>
                  </li>
                  @endcan
                  @can('hak-akses')
                  <li class="nav-item">
                     <a href="{{ route('hak-akses.index') }}" class="nav-link">
                        <i class="fas fa-circle nav-icon"></i>
                        <p>Hak Akses</p>
                     </a>
                  </li>
                  @endcan

               </ul>
            </li>
            @endif
            @if (Gate::allows('programstudi') || Gate::allows('divisi') || Gate::allows('jabatan'))
            <li class="nav-item">
               <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-database"></i>
                  <p>
                     Master Data
                     <i class="right fas fa-arrow-alt-circle-left"></i>
                  </p>
               </a>
               <ul class="nav nav-treeview">
                  @can('programstudi')
                  <li class="nav-item">
                     <a href="{{ route('programstudi.index') }}" class="nav-link">
                        <i class="fas fa-circle nav-icon"></i>
                        <p>Program Studi</p>
                     </a>
                  </li>
                  @endcan
                  @can('divisi')
                  <li class="nav-item">
                     <a href="{{ route('divisi.index') }}" class="nav-link">
                        <i class="fas fa-circle nav-icon"></i>
                        <p>Data Divisi</p>
                     </a>
                  </li>
                  @endcan
                  @can('jabatan')
                  <li class="nav-item">
                     <a href="{{ route('jabatan.index') }}" class="nav-link">
                        <i class="fas fa-circle nav-icon"></i>
                        <p>Data Jabatan</p>
                     </a>
                  </li>
                  @endcan

               </ul>
            </li>
            @endif
            @if (Gate::allows('pengurus') || Gate::allows('program-kerja'))
            <li class="nav-item">
               <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-dice-d6"></i>
                  <p>
                     Keorganisasian
                     <i class="right fas fa-arrow-alt-circle-left"></i>
                  </p>
               </a>
               <ul class="nav nav-treeview">
                  @can('pengurus')
                  <li class="nav-item">
                     <a href="{{ route('pengurus.index') }}" class="nav-link">
                        <i class="fas fa-circle nav-icon"></i>
                        <p>Data Pengurus</p>
                     </a>
                  </li>
                  @endcan
                  @can('program-kerja')
                  <li class="nav-item">
                     <a href="{{ route('program-kerja.index') }}" class="nav-link">
                        <i class="fas fa-circle nav-icon"></i>
                        <p>Program Kerja</p>
                     </a>
                  </li>
                  @endcan
               </ul>
            </li>
            @endif
            @if (Gate::allows('header') || Gate::allows('berita') || Gate::allows('profil-organisasi') || Gate::allows('galeri'))
            <li class="nav-item">
               <a href="#" class="nav-link">
                  <i class="nav-icon fas fa-globe"></i>
                  <p>
                     Konten Website
                     <i class="right fas fa-arrow-alt-circle-left"></i>
                  </p>
               </a>
               <ul class="nav nav-treeview">
                  @can('header')
                  <li class="nav-item">
                     <a href="{{ route('header.index') }}" class="nav-link">
                        <i class="fas fa-circle nav-icon"></i>
                        <p>Header</p>
                     </a>
                  </li>
                  @endcan
                  @can('berita')
                  <li class="nav-item">
                     <a href="{{ route('berita.index') }}" class="nav-link">
                        <i class="fas fa-circle nav-icon"></i>
                        <p>Kategori Berita</p>
                     </a>
                  </li>
                  @endcan
                  @can('profil-organisasi')
                  <li class="nav-item">
                     <a href="{{ route('profil-organisasi.index') }}" class="nav-link">
                        <i class="fas fa-circle nav-icon"></i>
                        <p>Profil Organisasi</p>
                     </a>
                  </li>
                  @endcan
                  @can('galeri')
                  <li class="nav-item">
                     <a href="{{ route('galeri.index') }}" class="nav-link">
                        <i class="fas fa-circle nav-icon"></i>
                        <p>Galeri</p>
                     </a>
                  </li>
                  @endcan
               </ul>
            </li>
           @can('laporan')<li class="nav-item">
            <a href="{{ route('laporan.index') }}" class="nav-link"><i class="nav-icon fas fa-file"></i>
                  <p>laporan</p>
               </a></li>
            @endcan
            @endif
            <li class="nav-header">PENGATURAN</li>
            <li class="nav-item">
               <a href="{{ route('profil') }}" class="nav-link">
                  <i class="nav-icon fas fa-user-circle"></i>
                  <p>Profil Saya</p>
               </a>
            </li>
            <li class="nav-item">
               <a href="{{ route('beranda') }}" class="nav-link">
                  <i class="nav-icon fas fa-sign-out-alt"></i>
                  <p>Logout</p>
               </a>
            </li>
         </ul>
      </nav>
   </div>
</aside>