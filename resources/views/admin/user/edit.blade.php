@extends('layouts.master')
@section('title', 'Edit User')
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Edit User</h3>
        </div>
        <form action="{{ route('user.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                @if(session('error'))
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-triangle"></i><strong> Peringatan!</strong> {{ session('error') }}
                </div>
                @endif
                @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong> Peringatan!</strong> Terdapat kesalahan pada input data. Silakan periksa kembali.
                </div>
                @endif
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', $user->username) }}" placeholder="Masukkan username">
                        @error('username')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" placeholder="Masukkan email">
                        @error('email')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label>Password Lama</label>
                        <input type="password" name="password_lama" class="form-control @error('password_lama') is-invalid @enderror" placeholder="Masukkan password lama">
                        @error('password_lama')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label>Password Baru</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password baru">
                        @error('password')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Status</label>
                            <select name="status" class="form-control @error('status') is-invalid @enderror">
                            <option value="aktif" {{ old('status', $user->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status', $user->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')
                        <small class="text-danger">{{ $message }}</small>
                         @enderror
                    </div>
                    <div class="form-group col-md-12">
                            <label>Batasi Hak Akses Pengguna</label>
                            <div>
                            @foreach ($roles as $role)
                            <div class="form-check form-check-inline">
                                <input type="checkbox" class="form-check-input role-checkbox" name="role_id" id="role{{ $role->id }}" value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'checked' : '' }}>
                                <label class="form-check-label" for="role{{ $role->id }}">{{ $role->nama_role }}</label>
                                </div>
                            @endforeach
                            </div>
                            @error('role_id')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                <div class="text-right">
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan </button>
                    <a href="{{ route('user.index') }}" class="btn btn-secondary"></i> Kembali</a>
                </div>
            </div>
        </form>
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