@extends('layouts.master')
@section('title', 'Edit Role')
@section('content')
<div class="container-fluid">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Form Edit Role</h5>
            </div>
            <form action="{{ route('hak-akses.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label>Nama Role</label>
                        <input type="text" name="nama_role" class="form-control @error('nama_role') is-invalid @enderror" value="{{ old('nama_role', $role->nama_role) }}" placeholder="Contoh: Operator" required>
                        @error('nama_role')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan role">{{ old('keterangan', $role->keterangan) }}</textarea>
                    </div>
                    <hr>
                    <div class="form-group">
                        <label class="font-weight-bold">Hak Akses Menu</label>
                        @error('permissions')
                        <div class="text-danger mb-2">{{ $message }}</div>
                        @enderror
                        <div>
                            @foreach ($permissions as $permission)
                            <div class="form-group form-check d-inline-block">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" class="form-check-input" id="permission{{ $permission->id }}"
                                    {{ in_array($permission->id, old('permissions', $role->permissions->pluck('id')->toArray())) ? 'checked' : '' }}>
                                <label class="form-check-label" for="permission{{ $permission->id }}">{{ $permission->nama_menu }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                        @if ($permissions->isEmpty())
                        <div class="alert alert-warning">
                            Belum ada daftar permission menu.
                        </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan </button>
                    <a href="{{ route('hak-akses.index') }}" class="btn btn-secondary">Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection