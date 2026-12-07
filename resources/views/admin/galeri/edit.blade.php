@extends('layouts.master')
@section('title', 'Edit Galeri')
@section('content')

<div class="container-fluid">
   <div class="row">
      <div class="col-12 text-secondary">
         <div class="card">
            <div class="card-header">
               <a href="{{ route('galeri.index') }}" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Kembali</a>
               <form method="POST" action="{{ route('galeri.update', $galeri->id) }}" enctype="multipart/form-data">
                  @csrf
                  @method('PUT')
                  <div class="form-row mt-3">
                     <div class="form-group col-md-6">
                        <label>Judul Galeri</label>
                        <input type="text" class="form-control" name="judul_galeri"value="{{ old('judul_galeri', $galeri->judul_galeri) }}"placeholder="Masukkan Judul Galeri" required>
                     </div>
                     <div class="form-group col-md-6">
                        <label>Tanggal Kegiatan</label>
                        <input type="date" class="form-control" name="tanggal_kegiatan"value="{{ old('tanggal_kegiatan', $galeri->tanggal_kegiatan) }}" required>
                     </div>
                     <div class="form-group col-md-6">
                        <label>Gambar Galeri</label>
                        <div class="mb-2">
                           <img src="{{ asset('storage/' . $galeri->gambar) }}" width="150" alt="Gambar Galeri">
                        </div>
                        <input type="file" class="form-control-file" name="gambar" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                     </div>
                     <div class="form-group col-md-6">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                           <option value="Aktif" {{ old('status', $galeri->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                           <option value="Tidak Aktif" {{ old('status', $galeri->status) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                     </div>
                     <div class="form-group col-md-12">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="4"placeholder="Masukkan Keterangan Galeri">{{ old('keterangan', $galeri->keterangan) }}</textarea>
                     </div>
                  </div>
                  <div class="mt-3 mb-3 text-right">
                     <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Update</button>
                     <button type="reset" class="btn btn-danger"><i class="fas fa-sync"></i> Reset</button>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection
