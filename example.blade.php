<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <title>HMP KA UIM</title>
   <meta content="width=device-width, initial-scale=1.0" name="viewport">
   <meta content="" name="keywords">
   <meta content="" name="description">
   <link href="{{ asset('panel/img/favicon.ico') }}" rel="icon">
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gs~tatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Nunito&family=Raleway:wght@700&display=swap" rel="stylesheet">
   <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
   <link href="lib/animate/animate.min.css" rel="stylesheet">
   <link href="{{asset ('panel/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset ('panel/css/style.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('template/dist/css/login.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    <div id="spinner" class="show bg-dark position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" style="width: 3rem; height: 3rem;" role="status"></div>
    </div>
    
   @include('frontend.navbar')
    <div class="container">
        <section class="welcome">
            <div class="content">
                <img src="{{ asset('template/dist/img/profilauth.png') }}" alt="Logo" class="welcome-img">
                <h1>Welcome Back!</h1>
                <p><i>"Silakan masuk untuk melanjutkan dan mengakses akun Anda</i>"</p>
                <span class="welcome-text"> Akses Akun Anda dengan Mudah</span>
            </div>
        </section>
        <section class="login">
            <div class="content">
                <h1>Log In</h1>
                <form action="{{ route('login.proses') }}" method="POST">
                    @csrf
                    <label for="email">Alamat Email </label>
                    <div class="input-group">
                        <i class="fa-regular fa-envelope">
                        </i><input type="email" id="email" name="email" placeholder="Masukkan  email Anda" value="{{ old('email') }}" required>
                    </div>
                    @error('email')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                    <label for="password">Password</label>
                    <div class="input-group">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="password" name="password"placeholder="Masukan password" required>
                        <button type="button" class="toggle-password" aria-label="Tampilkan password">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                    @if(session('error'))
                    <small class="text-danger">{{ session('error') }}</small>
                    @endif
                    <div class="form-options">
                        <!-- <label class="remember">
                            <input type="checkbox" name="remember"> Remember me
                        </label> -->
                        <!-- <a href="#" class="forgot">Lupa Password?</a> -->
                    </div>
                    <button type="submit" class="btn-login">Masuk <i class="fa-solid fa-arrow-right"></i></button>
                </form>
                <span class="divider">IStay Connected With Us</span>
                <div class="socials">
                    <a href="#" class="btn-social"><i class="fa-brands fa-tiktok"></i> Tiktok</a>
                    <a href="#" class="btn-social"><i class="fa-brands fa-instagram"></i> Instagram</a>
                </div>
                <span class="copy">&copy; 2026-2027</span>
            </div>
        </section>
    </div>
    
   
     @include('frontend.footer')
    <a href="#" class="btn btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('panel/lib/wow/wow.min.js')}}"></script>
    <script src="{{asset('panel/lib/easing/easing.min.js')}}"></script>
    <script src="{{asset('panel/lib/waypoints/waypoints.min.js')}}"></script>
    <script src="{{asset('panel/lib/countdown/jquery.countdown.min.js')}}"></script>
    <script src="{{asset ('panel/js/main.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
        const passwordInput = document.getElementById("password");
        const toggleBtn = document.querySelector(".toggle-password");
        const toggleIcon = toggleBtn.querySelector("i");
        toggleBtn.addEventListener("click", () => {
            const isHidden = passwordInput.type === "password";
            passwordInput.type = isHidden ? "text" : "password";
            toggleIcon.className = isHidden ?
                "fa-regular fa-eye-slash" :
                "fa-regular fa-eye";

            toggleBtn.setAttribute(
                "aria-label",
                isHidden ? "Sembunyikan password" : "Tampilkan password"
            );
        });
    </script>
</body>

</html>