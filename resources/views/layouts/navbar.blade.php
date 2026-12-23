<nav class="main-header navbar navbar-expand navbar-white navbar-light">
   <ul class="navbar-nav">
      <li class="nav-item">
         <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item text-bold h5 mt-1 "><i class="fas fa-circle text-secondary"></i> ORGANISASI</li>
   </ul>
   <ul class="navbar-nav ml-auto">
      <li class="nav-item dropdown">
         <a class="nav-link text-primary" data-toggle="dropdown" href="#">
            <i class="far fa-user"></i> Hy : {{ Auth::user()->username }}
         </a>
         <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <a href="#" class="dropdown-item">
               <div class="media">
                  <img src="{{asset('template/dist/img/profil.png')}}" alt="User Avatar" class="img-size-50 mr-3 img-circle">
                  <div class="media-body">
                     <h3 class="dropdown-item-title">
                        {{ Auth::user()->username }}
                        <span class="float-right text-sm text-danger"></span>
                     </h3>
                     <p class="text-sm text-muted">{{ Auth::user()->roleData->nama_role }}</p>
                  </div>
               </div>
            </a>
            
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item dropdown-footer"> Keluar</a>
         </div>
      </li>
      
   </ul>
</nav>   