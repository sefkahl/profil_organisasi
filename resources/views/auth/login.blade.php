<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SEVKA CODING | LOGIN</title>
    <link rel="stylesheet" href="{{ asset('template/dist/css/login.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
      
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