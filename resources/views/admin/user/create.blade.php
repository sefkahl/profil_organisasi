@extends('layouts.master')
@section('title', 'Tambah Data User')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 text-secondary">
            <div class="card">
                <div class="card-header">
                    <a href="{{ route('user.index') }}" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Kembali</a>
                </div>
                <div class="card-body">
                    @if(session('error'))
                    <div class="col-md-6">
                        <div class="alert alert-danger" role="alert">
                            <i class="fas fa-exclamation-triangle"></i><strong> Peringatan!</strong> {{ session('error') }}
                        </div>
                    </div>
                    @endif
                    <form method="POST" action="{{ route('user.store') }}">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="username">Username</label>
                                <input type="text"id="username" class="form-control 
                                @error('username') is-invalid @enderror"name="username"value="{{ old('username') }}" placeholder="Masukkan Username">
                                @error('username') <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="email">Email</label>
                                <input type="email"id="email" class="form-control @error('email') is-invalid @enderror"name="email"value="{{ old('email') }}"placeholder="Masukkan Email">
                                @error('email')<small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="password">Password</label>
                                <input type="password"id="password"class="form-control @error('password') is-invalid @enderror"name="password"placeholder="Masukkan Password">
                                @error('password') <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="password_confirmation">Konfirmasi Password</label>
                                <input type="password"id="password_confirmation"class="form-control"name="password_confirmation" placeholder="Ulangi Password">
                            </div>
                            <div class="form-group col-md-12">
                            <label>Role</label>
                                <div>
                                  @foreach ($roles as $role)
                                  <div class="form-check form-check-inline">
                                  <input type="checkbox"class="form-check-input role-checkbox"name="role_id"id="role{{ $role->id }}" value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'checked' : '' }}>
                                  <label class="form-check-label" for="role{{ $role->id }}">{{ $role->nama_role }}</label>
                                  </div>
                                 @endforeach
                              </div>
                            @error('role_id') <small class="text-danger">{{ $message }}</small>
                            @enderror
                            </div>
                        </div>
                        <div class="mt-3 mb-3 text-right">
                            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save </button>
                            <button type="reset" class="btn btn-danger"><i class="fas fa-sync"></i> Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.querySelectorAll('.role-checkbox').forEach(function(item) {
        item.addEventListener('change', function() {
            if (this.checked) {
                document.querySelectorAll('.role-checkbox').forEach(function(checkbox) {
                    if (checkbox !== item) {
                        checkbox.checked = false;
                    }
                });
            }
        });
    });
</script>
@endsection
