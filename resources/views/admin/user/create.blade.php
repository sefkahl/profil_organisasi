@extends('layouts.master')
@section('title', 'Tambah Data User')
@section('content')
<div class="container-fluid">
   <div class="row">
      <div class="col-md-8 text-secondary">
         <div class="card">
            <div class="card-header">
               <a href="{{ route('user.index') }}" class="btn btn-primary">
                  <i class="fas fa-arrow-left"></i> Kembali
               </a>

               <form method="POST" action="{{ route('user.store') }}">
                  @csrf

                  <div class="form-row mt-3">

                     <div class="form-group col-md-6">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" name="username"
                           value="{{ old('username') }}"
                           placeholder="Masukkan Username" required>
                        @error('username')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                     </div>

                     <div class="form-group col-md-6">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" name="email"
                           value="{{ old('email') }}"
                           placeholder="Masukkan Email" required>
                        @error('email')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                     </div>

                     <div class="form-group col-md-6">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" name="password"
                           placeholder="Masukkan Password" required>
                        @error('password')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                     </div>

                     <div class="form-group col-md-6">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" class="form-control" name="password_confirmation"
                           placeholder="Ulangi Password" required>
                     </div>

                     <div class="form-group col-md-6">
                        <label>Role</label>

                        <div class="d-flex">
                           <div class="form-check mr-4">
                              <input type="checkbox" class="form-check-input"
                                 name="role" id="admin" value="admin"
                                 {{ old('role') == 'admin' ? 'checked' : '' }}>
                              <label class="form-check-label" for="admin">Admin</label>
                           </div>

                           <div class="form-check">
                              <input type="checkbox" class="form-check-input"
                                 name="role" id="petugas" value="petugas"
                                 {{ old('role') == 'petugas' ? 'checked' : '' }}>
                              <label class="form-check-label" for="petugas">Petugas</label>
                           </div>
                        </div>

                        @error('role')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                     </div>
                  </div>

                  <div class="mt-3 mb-3 text-right">
                     <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Save
                     </button>

                     <button type="reset" class="btn btn-danger">
                        <i class="fas fa-sync"></i> Reset
                     </button>
                  </div>

               </form>
            </div>
         </div>
      </div>
   </div>
</div>
<script>
   const role = document.querySelectorAll('input[name="role"]');

   role.forEach(function(item) {
      item.addEventListener('change', function() {
         if (this.checked) {
            role.forEach(function(checkbox) {
               if (checkbox !== item) {
                  checkbox.checked = false;
               }
            });
         }
      });
   });
</script>
@endsection