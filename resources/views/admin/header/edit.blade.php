
@extends('layouts.master')
@section('title', 'Edit Data Header')
@section('content')
<div class="container-fluid">
   <div class="row">
      <div class="col-12 text-secondary">
         <div class="card">
            <div class="card-header">
               <a href="{{ route('header.index') }}" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Kembali</a>
               <form method="POST" action="{{ route('header.update', $header->id) }}" enctype="multipart/form-data">
                  @csrf
                  @method('PUT')

                  <div class="form-row mt-3">
                     <div class="form-group col-md-6">
                        <label>Nama Organisasi</label>
                        <input type="text" class="form-control" name="nama_organisasi" required value="{{ old('nama_organisasi', $header->nama_organisasi) }}" placeholder="Nama Singkatan Organisasi" required>
                     </div>

                     <div class="form-group col-md-6">
                        <label>Nama Universitas</label>
                        <input type="text" class="form-control" name="nama_universitas" required value="{{ old('nama_universitas', $header->nama_universitas) }}" placeholder="Nama Universitas" required>
                     </div>

                     <div class="form-group col-md-6">
                        <label>Judul Header</label>
                        <input type="text" class="form-control" name="judul_header" required value="{{ old('judul_header', $header->judul_header) }}" placeholder="Judul Header Organisasi" required>
                     </div>

                     <div class="form-group col-md-6">
                        <label>Detail Organisasi</label>
                        <textarea class="form-control" name="deskripsi_header" placeholder="Detail Organisasi" required>{{ old('deskripsi_header', $header->deskripsi_header) }}</textarea>
                     </div>

                     <div class="form-group col-md-6">
                        <label>Latar Header</label>

                        @if ($header->gambar_header)
                           <div class="mb-2">
                              <img src="{{ asset('storage/' . $header->gambar_header) }}" width="150" alt="Gambar Header">
                           </div>
                        @endif

                        <input type="file" class="form-control" name="gambar_header" accept=".jpg,.jpeg,.png" required>
                        @error('gambar_header')
                     <small class="text-danger d-block mt-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</small>
                        @enderror
                        <small> Format JPG, JPEG, PNG. Maksimal ukuran 2 MB..</small>
                     </div>

                     <div class="form-group col-md-6">
                        <label>Profil Organisasi</label>

                        @if ($header->gambar_profil)
                           <div class="mb-2">
                              <img src="{{ asset('storage/' . $header->gambar_profil) }}" width="150" alt="Gambar Profil">
                           </div>
                        @endif

                        <input type="file" class="form-control" name="gambar_profil" accept=".jpg,.jpeg,.png" required>
                        @error('gambar_profil')
                        <small class="text-danger d-block mt-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</small>
                        @enderror
                        <small> Format JPG, JPEG, PNG. Maksimal ukuran 2 MB..</small>
                     </div>

                     <div class="form-group col-md-6">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                           <option value="">-- Pilih Status --</option>
                           <option value="Aktif" {{ old('status', $header->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                           <option value="Nonaktif" {{ old('status', $header->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                     </div>
                  </div>

                  <div class="mt-3 mb-3 text-right">
                     <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Update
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
@endsection
