@extends('frontend.main')
@section('title', 'Tentang Kami')
@section('content')
    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center">
            <div class="page-header-text d-inline-block rounded m-4 p-4 m-lg-5 p-lg-5">
                <h1 class="display-3 text-white mb-3 animated slideInDown">Tentang Organisasi Kami</h1>
            </div>
        </div>
    </div>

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
                    <h1 class="text-success display-4">SEJARAH {{$header->nama_organisasi ??''}}</h1>
                    <h3 class=" text-dark display-5"></h3>
                    <p style="text-align: justify">{!! $profil->misi ?? '' !!}</p>
                    {{-- <div class="row g-4 pt-2">
                        <div class="col-sm-6 wow fadeIn" data-wow-delay="0.3s">
                            <div class="h-100">
                                <h3>">{{$header->nama_universitas ??''}}</h3>
                                <p>{{$profil->se}}</p>
                                <p class="text-white"><i class="fa fa-check text-primary me-2"></i>7 League Titles</p>
                                <p class="text-white"><i class="fa fa-check text-primary me-2"></i>4 Domestic Cups</p>
                                <p class="text-white mb-0"><i class="fa fa-check text-primary me-2"></i>2 European Trophies</p>
                            </div>
                        </div> --}}
                        {{-- <div class="col-sm-6 wow fadeIn" data-wow-delay="0.4s">
                            <div class="h-100 bg-primary rounded text-center p-4">
                                <p class="fs-5 text-white">A Legacy of Passion, Pride & Ambition. One Badge. One Family. One Unbreakable Spirit.</p>
                                <a class="btn btn-dark py-2 px-4" href="">Join Now</a>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team Start -->
    <div class="container-fluid py-5">
       
        <div class="container">

            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <h1 class="display-5 text-dark">PENGURS INTI HMP</h1>
            </div>
            <div class="row g-4">
                 @foreach ($pengurus->take(0) as $data )
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item">
                        <div class="team-img position-relative overflow-hidden rounded-top">
                            <div class="ratio ratio-1x1">
                                 @if ($data->foto)
                                 <img class="img-fluid w-100 h-100 object-fit-cover" src="{{ asset('storage/' . $data->foto) }}" alt="{{ $data->nama_lengkap }}">
                                 @endif
                            <div class="team-social">
                                <a class="btn btn-square" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square" href=""><i class="fab fa-x-twitter"></i></a>
                                <a class="btn btn-square" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                            </div>
                        </div>
                        <div class="bg-secondary rounded-bottom text-center p-4">
                            <h4>{{$data->nama_lengkap}}</h4>
                            <span>{{ $data->jabatan->nama_jabatan ?? '-' }}</span>
                        </div>
                    </div>
                </div>
                 @endforeach
            </div>
        </div>
    </div>
   @endsection