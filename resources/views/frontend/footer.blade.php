<div class="container-fluid bg-secondary text-light footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-4 col-md-6">
                <h4 class="mb-4">Get In Touch</h4>
                <div class="d-flex align-items-center mb-2">
                    <div class="btn-square bg-dark flex-shrink-0 me-3">
                        <span class="fa fa-map-marker-alt text-primary"></span>
                    </div>
                    <span>Alamat</span>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <div class="btn-square bg-dark flex-shrink-0 me-3">
                        <span class="fa fa-phone-alt text-primary"></span>
                    </div>
                    <span>NO HP</span>
                </div>
                <div class="d-flex align-items-center">
                    <div class="btn-square bg-dark flex-shrink-0 me-3">
                        <span class="fa fa-envelope-open text-primary"></span>
                    </div>
                    <span>Email Anda</span>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <h4 class="mb-4">Navigasi</h4>
                <a class="btn btn-link" href="{{route('beranda')}}">Beranda</a>
                <a class="btn btn-link" href="{{route('tentang_kami')}}">Tentang Kami</a>
                <a class="btn btn-link" href="">Kepengurusan</a>
                <a class="btn btn-link" href="">Program Kerja</a>
                <a class="btn btn-link" href="">Berita</a>
            </div>
            <div class="col-lg-4 col-md-6">
                <h4 class="mb-4">Kirim Komentar</h4>
                <form action="" method="POST">
                    @csrf

                    <div class="position-relative mb-2">
                        <input class="form-control bg-dark border-0 w-100 py-3 ps-4 pe-5 text-white"
                            type="text" name="nama" placeholder="Nama Lengkap" required>
                    </div>
                    <div class="position-relative mb-2">
                        <textarea class="form-control bg-dark border-0 w-100 py-3 ps-4 pe-5 text-white" name="komentar"
                            rows="2" placeholder="Tuliskan komentar atau saran Anda..." required></textarea>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-danger mb-2 px-2 py-1">
                            <i class="fa fa-paper-plane me-2"></i> Kirim
                        </button>
                    </div>
                </form>

                <div class="d-flex pt-1 m-n1">
                    <a class="btn btn-lg-square btn-dark text-primary m-1" href=""><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-lg-square btn-dark text-primary m-1" href=""><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-lg-square btn-dark text-primary m-1" href=""><i class="fab fa-youtube"></i></a>
                    <a class="btn btn-lg-square btn-dark text-primary m-1" href=""><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="copyright rounded-top">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; <a class="border-bottom" href="#">Your Site Name</a>, All Right Reserved.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    Designed By <a class="border-bottom" href="https://htmlcodex.com">HTML Codex</a>
                </div>
            </div>
        </div>
    </div>
</div>