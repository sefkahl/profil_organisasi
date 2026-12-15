@extends('frontend.main')
@section('title', 'Beranda')
@section('content')
    <div class="container-fluid p-0  wow fadeIn" data-wow-delay="0.1s">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner rounded">
               <div class="carousel-item active">
                    @if ($header)
                    <img class="w-100" height="1000px"  src="{{ asset('storage/' . $header->gambar_header) }}" alt="Foto">
                @endif
                  <div class="carousel-caption d-flex align-items-center justify-content-center">
                              <div class="caption-text d-inline rounded m-4 p-4 m-lg-5 p-lg-5">
                                 <h2 class="display-4 text-success animated slideInDown mb-4">WELCOME TO WEBSITE</h2>
                                 <h1 class="display-3  text-white animated slideInDown"> {{ $header->judul_header ?? '' }}</h1>
                                 <p class="fs-1 text-warning animated slideInDown">{{ $header->nama_universitas ??'' }}</p>
                                 <a href="" class="btn btn-success py-2 px-4 animated slideInDown">Read More</a>
                              </div>
                    </div>
                </div>
                <div class="carousel-item">
                          @if ($header)
                    <img class="w-100" height="1000px" src="{{ asset('storage/' . $header->gambar_header) }}" alt="Image">
                @endif
                    <div class="carousel-caption d-flex align-items-center justify-content-center">
                        <div class="caption-text d-inline rounded m-4 p-4 m-lg-5 p-lg-5">
                            <h2 class="text-primary animated slideInDown">The Lions Are Ready</h2>  
                            <h1 class="display-1 mb-4 text-white animated slideInDown">Built on History.<br>Driven by Ambition</h1>
                            <p class="fs-4 text-light mb-5 animated slideInDown">Chasing Glory Across Europe</p>
                            <a href="" class="btn btn-primary py-3 px-5 animated slideInDown">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
           
            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- Match Start -->
   
    <!-- Match End -->


    <!-- Highlight Start -->
   


    <!-- About Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                     @if ($header)
                    <img class="w-100" src="{{ asset('storage/' . $header->gambar_header) }}" alt="Foto">
                @endif
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.2s">
                    <h1 class="display-5 text-dark">Tentang Orgnisasi Kami</h1>
                    <p class="text-dark" style="text-align: justify">{{$profil->sejarah ?? ''}}</p>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Match Start -->
  
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="d-inline-block bg-secondary rounded text-primary py-2 px-3 mb-3">Our Players</p>
                <h1 class="display-5">Meet the Golden Lions</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item">
                        <div class="team-img position-relative overflow-hidden rounded-top">
                            <img class="img-fluid w-100" src="img/team-1.jpg" alt="">
                            <div class="team-social">
                                <a class="btn btn-square" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square" href=""><i class="fab fa-x-twitter"></i></a>
                                <a class="btn btn-square" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                        <div class="bg-secondary rounded-bottom text-center p-4">
                            <h4>Luca Moretti</h4>
                            <span>Goalkeeper</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="team-item">
                        <div class="team-img position-relative overflow-hidden rounded-top">
                            <img class="img-fluid w-100" src="img/team-2.jpg" alt="">
                            <div class="team-social">
                                <a class="btn btn-square" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square" href=""><i class="fab fa-x-twitter"></i></a>
                                <a class="btn btn-square" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                        <div class="bg-secondary rounded-bottom text-center p-4">
                            <h4>Matteo Ricci</h4>
                            <span>Defender</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="team-item">
                        <div class="team-img position-relative overflow-hidden rounded-top">
                        <img class="img-fluid w-100" src="img/team-3.jpg" alt="">
                        <div class="team-social">
                        <a class="btn btn-square" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-square" href=""><i class="fab fa-x-twitter"></i></a>
                         <a class="btn btn-square" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                        <div class="bg-secondary rounded-bottom text-center p-4">
                            <h4>Jonas Keller</h4>
                            <span>Defender</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="team-item">
                        <div class="team-img position-relative overflow-hidden rounded-top">
                        <img class="img-fluid w-100" src="img/team-4.jpg" alt="">
                        <div class="team-social">
                        <a class="btn btn-square" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-square" href=""><i class="fab fa-x-twitter"></i></a>
                        <a class="btn btn-square" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                        </div>
                        <div class="bg-secondary rounded-bottom text-center p-4">
                            <h4>Adrian Costa</h4>
                            <span>Midfielder</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item">
                        <div class="team-img position-relative overflow-hidden rounded-top">
                        <img class="img-fluid w-100" src="img/team-5.jpg" alt="">
                        <div class="team-social">
                        <a class="btn btn-square" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-square" href=""><i class="fab fa-x-twitter"></i></a>
                        <a class="btn btn-square" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                        </div>
                        <div class="bg-secondary rounded-bottom text-center p-4">
                            <h4>Marco Bellini</h4>
                            <span>Midfielder</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="team-item">
                        <div class="team-img position-relative overflow-hidden rounded-top">
                        <img class="img-fluid w-100" src="img/team-6.jpg" alt="">
                        <div class="team-social">
                        <a class="btn btn-square" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-square" href=""><i class="fab fa-x-twitter"></i></a>
                        <a class="btn btn-square" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                        </div>
                        <div class="bg-secondary rounded-bottom text-center p-4">
                            <h4>Elias Novak</h4>
                            <span>Forward</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="team-item">
                        <div class="team-img position-relative overflow-hidden rounded-top">
                        <img class="img-fluid w-100" src="img/team-7.jpg" alt="">
                        <div class="team-social">
                        <a class="btn btn-square" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-square" href=""><i class="fab fa-x-twitter"></i></a>
                        <a class="btn btn-square" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                        </div>
                        <div class="bg-secondary rounded-bottom text-center p-4">
                            <h4>Leonardo Bianchi</h4>
                            <span>Forward</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="team-item">
                        <div class="team-img position-relative overflow-hidden rounded-top">
                        <img class="img-fluid w-100" src="img/team-8.jpg" alt="">
                        <div class="team-social">
                        <a class="btn btn-square" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-square" href=""><i class="fab fa-x-twitter"></i></a>
                        <a class="btn btn-square" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                        </div>
                        <div class="bg-secondary rounded-bottom text-center p-4">
                            <h4>Victor Santos</h4>
                            <span>Striker</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="d-inline-block bg-secondary rounded text-primary py-2 px-3 mb-3">Club Events</p>
                <h1 class="display-5">Football Beyond the Pitch</h1>
            </div>
           
<!-- Komentar Pengunjung Start -->
<div class="container-fluid py-4">
    <div class="container">

        <div class="text-center mb-4">
            <h6 class="text-success">KOMENTAR PENGUNJUNG</h6>
            <h3 class="text-dark">Apa Kata Mereka?</h3>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div id="komentarCarousel" class="carousel slide"
                    data-bs-ride="carousel" data-bs-interval="3000">

                    <div class="carousel-inner">

                        <div class="carousel-item active">
                            <div class="bg-white shadow-sm rounded p-4 text-center">
                                <i class="fa fa-user-circle fa-2x text-success mb-2"></i>
                                <h6 class="text-dark mb-2">Andi Saputra</h6>
                                <p class="text-muted mb-0">
                                    Website HMP Komputerisasi Akuntansi sangat
                                    informatif dan menarik. Semoga semakin berkembang.
                                </p>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="bg-white shadow-sm rounded p-4 text-center">
                                <i class="fa fa-user-circle fa-2x text-success mb-2"></i>
                                <h6 class="text-dark mb-2">Siti Rahma</h6>
                                <p class="text-muted mb-0">
                                    Semoga HMP terus menjadi wadah untuk
                                    mengembangkan kreativitas dan kemampuan mahasiswa.
                                </p>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="bg-white shadow-sm rounded p-4 text-center">
                                <i class="fa fa-user-circle fa-2x text-success mb-2"></i>
                                <h6 class="text-dark mb-2">Rizky Pratama</h6>
                                <p class="text-muted mb-0">
                                    Organisasi yang memberikan banyak pengalaman
                                    dan kesempatan untuk belajar bersama.
                                </p>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>
</div>
<!-- Komentar Pengunjung End -->

               
            </div>
        </div>
    </div>
           @endsection