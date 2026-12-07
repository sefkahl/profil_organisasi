@extends('frontend.main')
@section('content')
    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center">
            <div class="page-header-text d-inline-block rounded m-4 p-4 m-lg-5 p-lg-5">
                <h1 class="display-1 text-white mb-3 animated slideInDown">About</h1>
                <nav aria-label="breadcrumb animated slideInDown">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                        <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li>
                        <li class="breadcrumb-item text-primary active" aria-current="page">About</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- About Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <img class="img-fluid w-100 h-100 rounded" src="img/about.jpg" alt="">
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.2s">
                    <h6 class="d-inline-block bg-secondary rounded text-primary py-2 px-3 mb-3">About Us</h6>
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


    <!-- Team Start -->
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
   @endsection