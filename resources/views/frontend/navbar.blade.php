 <nav class="navbar navbar-expand-lg bg-secondary navbar-dark sticky-top py-lg-0 px-lg-5 wow fadeIn" data-wow-delay="0.1s">
     <a href="index.html" class="navbar-brand d-flex align-items-center ms-4 ms-lg-0">
       <img class="border rounded-circle" width="45" height="45" src="{{ asset('storage/' . $header->first()->gambar_profil) }}" alt="Foto Profil" style="!important; object-fit: cover;">
         <h2 class="text-light ms-2 mb-0">{{$header->nama_organisasi}}</h2>
     </a>
     <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"><span class="navbar-toggler-icon"></span> </button>
     <div class="collapse navbar-collapse" id="navbarCollapse">
         <div class="navbar-nav ms-auto p-4 p-lg-0">
             <a href="{{route('beranda')}}" class="nav-item nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a>
             <a href="{{route('tentang_kami')}}" class="nav-item nav-link {{ request()->routeIs('tentang_kami') ? 'active' : '' }}">Tentang Kami</a>
             <a href="{{route('proker')}}" class="nav-item nav-link {{ request()->routeIs('program-kerja') ? 'active' : '' }}">Program Kerja</a>
             <a href="{{route('kontak')}}" class="nav-item nav-link {{ request()->routeIs('kontak') ? 'active' : ''}}">Kontak</a>
             <div class="nav-item dropdown"> <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">data</a>
         <div class="dropdown-menu m-0">
            <a href="highlight.html" class="dropdown-item">Highlights</a>
            <a href="event.html" class="dropdown-item">Club Events</a>
            <a href="404.html" class="dropdown-item">404 Page</a>
         </div>
            </div>
            <a href="contact.html" class="nav-item nav-link">Kontak</a>
            </div>
            <a href="{{route('login')}}" class="btn btn-success rounded-5 py-1 px-3d-none d-lg-block"><i class="fas fa-sign-in-alt"></i> Masuk</a>
      </div>
</nav>