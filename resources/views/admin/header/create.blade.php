
@extends('layouts.master')
@section('title', 'Tambah Data Header')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 text-secondary">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Tambah Data</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('header.index') }}" class="btn btn-primary mb-3"><i class="fas fa-arrow-left"></i> Kembali</a>
                    <form method="POST" action="{{ route('header.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Nama Organisasi</label>
                                <input type="text" class="form-control @error('nama_organisasi') is-invalid @enderror" name="nama_organisasi" value="{{ old('nama_organisasi') }}" placeholder="Nama Singkatan Organisasi" required>
                                @error('nama_organisasi')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label>Nama Universitas</label>
                                <input type="text" class="form-control @error('nama_universitas') is-invalid @enderror" name="nama_universitas" value="{{ old('nama_universitas') }}" placeholder="Nama Universitas" required>
                                @error('nama_universitas')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label>Judul Header</label>
                                <input type="text" class="form-control @error('judul_header') is-invalid @enderror" name="judul_header" value="{{ old('judul_header') }}" placeholder="Judul Header Organisasi" required>
                                @error('judul_header')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                             <div class="form-group col-md-6">
                                <label>Status</label>
                                <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="Nonaktif" {{ old('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                                @error('status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label>Latar Header</label>
                                <input type="file" class="form-control @error('gambar_header') is-invalid @enderror" name="gambar_header" accept=".jpg,.jpeg,.png">
                                <small class="text-muted">Format JPG, JPEG, PNG. Ukuran maksimal 5 MB.</small>
                                @error('gambar_header')
                                    <br><small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label>Profil Organisasi</label>
                                <input type="file" class="form-control @error('gambar_profil') is-invalid @enderror" name="gambar_profil" accept=".jpg,.jpeg,.png">
                                <small class="text-muted">Format JPG, JPEG, PNG. Ukuran maksimal 5 MB.</small>
                                @error('gambar_profil')
                                    <br><small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                           
                            <div class="form-group col-md-12">
                                <label>Detail Organisasi</label>
                                <textarea class="form-control @error('deskripsi_header') is-invalid @enderror" name="deskripsi_header" rows="3" placeholder="Detail Organisasi">{{ old('deskripsi_header') }}</textarea>
                                @error('deskripsi_header')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <hr>
                        <div class="text-right">
                            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                            <button type="reset" class="btn btn-danger"><i class="fas fa-sync"></i> Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
