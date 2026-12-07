@extends('layouts.master')
@section('title', 'Edit Berita')
@section('content')
<div class="container-fluid">
   <div class="row">
      <div class="col-12 text-secondary">
         <div class="card">
            <div class="card-header">
               <a href="{{ route('berita.index') }}" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Kembali </a>
               <form method="POST" action="{{ route('berita.update', $berita->id) }}" enctype="multipart/form-data">
                  @csrf
                  @method('PUT')
                  <div class="form-row mt-3">
                     <div class="form-group col-md-6">
                        <label>Judul Berita</label>
                        <input type="text" class="form-control" name="judul_berita"value="{{ old('judul_berita', $berita->judul_berita) }}"placeholder="Masukkan Judul Berita" maxlength="20" required>
                     </div>
                     <div class="form-group col-md-6">
                        <label>Penulis</label>
                        <input type="text" class="form-control" name="penulis"value="{{ old('penulis', $berita->penulis) }}"placeholder="Masukkan Nama Penulis" maxlength="30">
                     </div>
                     <div class="form-group col-md-6">
                        <label>Tanggal Publikasi</label>
                        <input type="date" class="form-control" name="tanggal_publikasi"value="{{ old('tanggal_publikasi', $berita->tanggal_publikasi) }}" required>
                     </div>
                     <div class="form-group col-md-6">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                           <option value="">-- Pilih Status --</option>
                           <option value="Draft" {{ old('status', $berita->status) == 'Draft' ? 'selected' : '' }}>Draft</option>
                           <option value="Publikasi" {{ old('status', $berita->status) == 'Publikasi' ? 'selected' : '' }}>Publikasi</option>
                        </select>
                     </div>
                     <div class="form-group col-md-12">
                        <label>Gambar Berita</label>
                        <input type="file" class="form-control" name="gambar" accept=".jpg,.jpeg,.png">
                        <small class="text-muted">Format JPG, JPEG, PNG. Maksimal 5 MB.</small>

                        @if ($berita->gambar)
                           <div class="mt-2">
                              <img src="{{ asset('storage/' . $berita->gambar) }}"width="150" height="100" style="object-fit: cover;" class="rounded">
                           </div>
                        @endif
                     </div>
                     <div class="form-group col-md-12">
                        <label>Isi Berita</label>
                        <textarea name="isi_berita" class="form-control" rows="5"placeholder="Masukkan Isi Berita" maxlength="300" required>{{ old('isi_berita', $berita->isi_berita) }}</textarea>
                     </div>
                  </div>
                  <div class="mt-3 mb-3 text-right">
                     <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Update</button>
                     <a href="{{ route('berita.index') }}" class="btn btn-danger"><i class="fas fa-times"></i> Batal </a>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection
