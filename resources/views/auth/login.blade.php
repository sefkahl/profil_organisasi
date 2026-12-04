<!DOCTYPE html>
<html lang="id">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>SEVKA CODING | lOGIN</title>
   <link rel="stylesheet" href="{{asset ('template/dist/css/login.css')}}">
   <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">   
</head>

<body>

   <div class="container">
      <div class="form-box login">
         <form action="{{ route('login.proses') }}" method="POST">
            @csrf
            <h1>Login</h1>
            <div class="input-box">
               <input type="email" name="email" placeholder="Alamat Email" value="{{old('email')}}" required>
               <i class='bx bxs-user'></i>
            </div>
            <div class="input-box">
               <input type="password" name="password" id="password" placeholder="Masukan Password" required>
               <i class='bx bxs-lock-alt show-password' id="password-lock"></i>
            </div>
            <button type="submit" class="btn"><i class="fa-solid fa-right-to-bracket"></i> Masuk</button>
            <p>Contact Me</p>
            <div class="social-icons">
               <a href="#"><i class='bx bxl-google'></i></a>
               <a href="#"><i class='bx bxl-facebook'></i></a>
               <a href="#"><i class='bx bxl-github'></i></a>
               <a href="#"><i class='bx bxl-linkedin'></i></a>
            </div>
         </form>
      </div>
      <div class="toggle-box">
         <div class="toggle-panel toggle-left">
            <div class="prfoil">
               <img src="{{asset ('template/dist/img/logo.png') }}" width="300px" height="300px" alt="hallo">
            </div>
            {{-- <h1>Hello, Welcome!</h1> --}}
         </div>
   <script src="{{asset ('template/dist/js/login.js')}}"></script>
     <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
      $('.show-password').on('click', function(){
         if($('#password').attr('type') == 'password') {
            $('#password').attr('type', 'text');
            $('#password-lock').attr('class', 'bx bxs-lock-open-alt show-password');
         } else {
            $('#password').attr('type', 'password');
            $('#password-lock').attr('class', 'bx bxs-lock-alt show-password');
         }
      });
   </script>
   
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    @if (session('error'))
        Swal.fire({
            title: 'Login Gagal!',
            text: @json(session('error')),
            icon: 'error',
            confirmButtonText: 'Coba Lagi',
            confirmButtonColor: '#dc3545'
        });
    @endif

    // Alert 
    @if ($errors->any())
        Swal.fire({
            title: 'Periksa Kembali!',
            text: @json($errors->first()),
            icon: 'warning',
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#f0ad4e'
        });
    @endif
</script>
</body>
</html>