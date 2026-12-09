@extends('frontend.main')
@section('title', 'Beranda')
@section('content')


    <div class="container-fluid p-0 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner rounded">
               <div class="carousel-item active">
                    @if ($header)
                    <img class="w-100" src="{{ asset('storage/' . $header->gambar_header) }}" alt="Foto">
                @endif
                  <div class="carousel-caption d-flex align-items-center justify-content-center">
                              <div class="caption-text d-inline rounded m-4 p-4 m-lg-5 p-lg-5">
                                 <h2 class="text-success animated slideInDown mb-4">WELCOME TO WEBSITE</h2>
                                 <h1 class="display-4 mb-4 text-white animated slideInDown"> {{ $header->judul_header ?? '' }}</h1>
                                 <p class="fs-1 text-warning mb-5 animated slideInDown">{{ $header->nama_universitas ??'' }}</p>
                                 <a href="" class="btn btn-primary py-3 px-5 animated slideInDown">Read More</a>
                              </div>
                    </div>
                </div>
                <div class="carousel-item">
                          @if ($header)
                    <img class="w-100" src="{{ asset('storage/' . $header->gambar_header) }}" alt="Image">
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
                    <img class="img-fluid w-100 h-100 rounded" src="img/about.jpg" alt="">
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.2s">
                    <h6 class="d-inline-block bg-secondary rounded text-primary py-2 px-3 mb-3">Tentang Kami</h6>
                    <h1 class="display-5">More Than a Football Club</h1>
                    <p class="fs-4 text-muted mb-4">Founded in 1912</p>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc in vulputate turpis, ut rhoncus odio. Donec tellus dolor, finibus eu vulputate ut, finibus eu nisi. Mauris id urna varius, dapibus libero et, mattis nisi. Aliquam laoreet, elit rhoncus malesuada dapibus, tortor metus efficitur quam, viverra fermentum est est egestas nisi.</p>
                    <p class="mb-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc in vulputate turpis, ut rhoncus odio. Donec tellus dolor, finibus eu vulputate ut, finibus eu nisi. Mauris id urna varius, dapibus libero et, mattis nisi.</p>
                    <div class="row g-4 pt-2">
                        <div class="col-sm-6 wow fadeIn" data-wow-delay="0.3s">
                            <div class="h-100">
                                <h3>Achievements</h3>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc in vulputate turpis, ut rhoncus odio.</p>
                                <p class="text-white"><i class="fa fa-check text-primary me-2"></i>7 League Titles</p>
                                <p class="text-white"><i class="fa fa-check text-primary me-2"></i>4 Domestic Cups</p>
                                <p class="text-white mb-0"><i class="fa fa-check text-primary me-2"></i>2 European Trophies</p>
                            </div>
                        </div>
                        <div class="col-sm-6 wow fadeIn" data-wow-delay="0.4s">
                            <div class="h-100 bg-primary rounded text-center p-4">
                                <p class="fs-5 text-white">A Legacy of Passion, Pride & Ambition. One Badge. One Family. One Unbreakable Spirit.</p>
                                <a class="btn btn-dark py-2 px-4" href="">Join Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Match Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="d-inline-block bg-secondary rounded text-primary py-2 px-3 mb-3">Upcoming Matches</p>
                <h1 class="display-5">The Road to Glory Continues</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="match-item position-relative overflow-hidden bg-secondary rounded d-flex h-100 p-5 ps-0">
                        <div class="bg-dark rounded-end d-none d-sm-flex flex-column flex-shrink-0 align-items-center justify-content-center" style="width: 75px; height: 75px;">
                            <h3 class="text-primary mb-0">01</h3>
                            <span>JAN</span>
                        </div>
                        <div class="text-center w-100 ps-4">
                            <div class="d-flex align-items-center justify-content-around mb-4">
                                <div class="text-center">
                                    <img class="img-fluid rounded mb-3" src="img/logo-1.png" alt="">
                                    <h6>Aurelia FC</h6>
                                </div>
                                <div class="bg-primary text-white rounded py-2 px-3">VS</div>
                                <div class="text-center">
                                    <img class="img-fluid rounded mb-3" src="img/logo-2.png" alt="">
                                    <h6>Valencia CF</h6>
                                </div>
                            </div>
                            <h4>UEFA Champions League</h4>
                            <p>Aurelia Grand Stadium</p>
                        </div>
                        <a class="btn btn-primary py-2 px-3" href="">Buy Ticket</a>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="match-item position-relative overflow-hidden bg-secondary rounded d-flex h-100 p-5 ps-0">
                        <div class="bg-dark rounded-end d-none d-sm-flex flex-column flex-shrink-0 align-items-center justify-content-center" style="width: 75px; height: 75px;">
                            <h3 class="text-primary mb-0">01</h3>
                            <span>JAN</span>
                        </div>
                        <div class="text-center w-100 ps-4">
                            <div class="d-flex align-items-center justify-content-around mb-4">
                                <div class="text-center">
                                    <img class="img-fluid rounded mb-3" src="img/logo-4.png" alt="">
                                    <h6>AS Roma</h6>
                                </div>
                                <div class="bg-primary text-white rounded py-2 px-3">VS</div>
                                <div class="text-center">
                                    <img class="img-fluid rounded mb-3" src="img/logo-1.png" alt="">
                                    <h6>Aurelia FC</h6>
                                </div>
                            </div>
                            <h4>Serie A</h4>
                            <p>Aurelia Grand Stadium</p>
                        </div>
                        <a class="btn btn-primary py-2 px-3" href="">Buy Ticket</a>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="match-item position-relative overflow-hidden bg-secondary rounded d-flex h-100 p-5 ps-0">
                        <div class="bg-dark rounded-end d-none d-sm-flex flex-column flex-shrink-0 align-items-center justify-content-center" style="width: 75px; height: 75px;">
                            <h3 class="text-primary mb-0">01</h3>
                            <span>JAN</span>
                        </div>
                        <div class="text-center w-100 ps-4">
                            <div class="d-flex align-items-center justify-content-around mb-4">
                                <div class="text-center">
                                    <img class="img-fluid rounded mb-3" src="img/logo-4.png" alt="">
                                    <h6>Inter Milan</h6>
                                </div>
                                <div class="bg-primary text-white rounded py-2 px-3">VS</div>
                                <div class="text-center">
                                    <img class="img-fluid rounded mb-3" src="img/logo-1.png" alt="">
                                    <h6>Aurelia FC</h6>
                                </div>
                            </div>
                            <h4>Serie A</h4>
                            <p>Aurelia Grand Stadium</p>
                        </div>
                        <a class="btn btn-primary py-2 px-3" href="">Buy Ticket</a>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="match-item position-relative overflow-hidden bg-secondary rounded d-flex h-100 p-5 ps-0">
                        <div class="bg-dark rounded-end d-none d-sm-flex flex-column flex-shrink-0 align-items-center justify-content-center" style="width: 75px; height: 75px;">
                            <h3 class="text-primary mb-0">01</h3>
                            <span>JAN</span>
                        </div>
                        <div class="text-center w-100 ps-4">
                            <div class="d-flex align-items-center justify-content-around mb-4">
                                <div class="text-center">
                                    <img class="img-fluid rounded mb-3" src="img/logo-1.png" alt="">
                                    <h6>Aurelia FC</h6>
                                </div>
                                <div class="bg-primary text-white rounded py-2 px-3">VS</div>
                                <div class="text-center">
                                    <img class="img-fluid rounded mb-3" src="img/logo-3.png" alt="">
                                    <h6>Borussia Dortmund</h6>
                                </div>
                            </div>
                            <h4>UEFA Champions League</h4>
                            <p>Aurelia Grand Stadium</p>
                        </div>
                        <a class="btn btn-primary py-2 px-3" href="">Buy Ticket</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
            <div class="row g-4">
                <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.1s">
                    <div class="bg-secondary rounded h-100 p-4">
                        <img class="img-fluid rounded w-100 mb-4" src="img/event-1.jpg" alt="">
                        <a href="#" class="h4 d-inline-block">Aurelia FC Fan Festival</a>
                        <p class="text-white">Meet the Players | Live Music | Family Fun</p>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc in vulputate turpis</p>
                        <hr class="w-25">
                        <p class="mb-1"><i class="fa fa-clock text-primary me-2"></i>10:00 AM - 18:00 PM</p>
                        <p class="mb-1"><i class="fa fa-calendar-alt text-primary me-2"></i>Jan 01 - Jan 10, 2045</p>
                        <p class="mb-0"><i class="fa fa-map-marker-alt text-primary me-2"></i>123 Street, New York, USA</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.3s">
                    <div class="bg-secondary rounded h-100 p-4">
                        <img class="img-fluid rounded w-100 mb-4" src="img/event-2.jpg" alt="">
                        <a href="#" class="h4 d-inline-block">Legends of Aurelia Night</a>
                        <p class="text-white">Celebrating the Heroes of Our History</p>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc in vulputate turpis</p>
                        <hr class="w-25">
                        <p class="mb-1"><i class="fa fa-clock text-primary me-2"></i>10:00 AM - 18:00 PM</p>
                        <p class="mb-1"><i class="fa fa-calendar-alt text-primary me-2"></i>Jan 01 - Jan 10, 2045</p>
                        <p class="mb-0"><i class="fa fa-map-marker-alt text-primary me-2"></i>123 Street, New York, USA</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay="0.5s">
                    <div class="bg-secondary rounded h-100 p-4">
                        <img class="img-fluid rounded w-100 mb-4" src="img/event-3.jpg" alt="">
                        <a href="#" class="h4 d-inline-block">Junior Lions Football Camp</a>
                        <p class="text-white">Train | Learn | Believe</p>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc in vulputate turpis</p>
                        <hr class="w-25">
                        <p class="mb-1"><i class="fa fa-clock text-primary me-2"></i>10:00 AM - 18:00 PM</p>
                        <p class="mb-1"><i class="fa fa-calendar-alt text-primary me-2"></i>Jan 01 - Jan 10, 2045</p>
                        <p class="mb-0"><i class="fa fa-map-marker-alt text-primary me-2"></i>123 Street, New York, USA</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
           @endsection