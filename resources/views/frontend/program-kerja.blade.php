@extends('frontend.main')
@section('title', 'Program Keja')
@section('content')
            <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
                <div class="container text-center">
                    <div class="page-header-text d-inline-block rounded m-4 p-4 m-lg-5 p-lg-5">
                    <h1 class="display-1 text-white mb-3 animated slideInDown">Events</h1>
                    <nav aria-label="breadcrumb animated slideInDown">
                    <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                    <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li>
                    <li class="breadcrumb-item text-primary active" aria-current="page">Events</li>
                    </ol>
                    </nav>
                </div>
            </div>
        </div>
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                    <p class="d-inline-block bg-secondary rounded text-primary py-2 px-3 mb-3">Club Events</p>
                    <h1 class="display-5 text-dark">Football Beyond the Pitch</h1>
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
    <a href="#" class="btn btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
   @endsection