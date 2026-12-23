@extends('frontend.main')
@section('title', 'Beranda')
@section('content')
    <div class="container-fluid p-0  wow fadeIn" data-wow-delay="0.1s">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner rounded">
                <div class="carousel-item active">
                    @if ($profil)
                        <img class="w-100" height="400px" src="{{ asset('storage/' . $profil->foto) }}"alt="Foto" data-wow-delay="0.5s">
                    @endif
                    <div class="carousel-caption d-flex align-items-center justify-content-center">
                        <div class="caption-text d-inline rounded m-4 p-4 m-lg-5 p-lg-5">
                            <h2 class="display-2 text-white animated slideInDown mb-4">Tentang Kami</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div> 
    </div>
    <div class="container-fluid py-5 mt-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                   @if ($profil && $profil->foto_sejarah)
                  <img class="w-100" height="400px" src="{{ asset('storage/' . $profil->foto_sejarah) }}" alt="Foto">
                  @endif
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.2s">
                    <h1 class="display-5 text-dark">Tentang Orgnisasi Kami</h1>
                    <p class="text-dark" style="text-align: justify">{{ $profil->sejarah ?? '' }}</p>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
