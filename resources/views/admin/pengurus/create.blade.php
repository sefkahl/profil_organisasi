@extends('layouts.master')
@section('title', 'Tambah Data Pengurus')
@section('content')
<div class="container-fluid">
   <div class="row">
      <div class="col-12 text-secondary">
         <div class="card">
            <div class="card-header">
               <a href="{{ route('pengurus.index') }}" class="btn btn-primary"> <i class="fas fa-arrow-left"></i> Kembali </a>
               <form method="POST" action="{{ route('pengurus.store') }}" enctype="multipart/form-data">
                  @csrf
                  <div class="form-row mt-3">
                     <div class="form-group col-md-6">
                        <label>Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Masukkan Nama Lengkap" required>
                     </div>

                     <div class="form-group col-md-6">
                        <label>NIM</label>
                        <input type="text" class="form-control" name="nim" value="{{ old('nim') }}" placeholder="Masukkan NIM" maxlength="15" required>
                     </div>

                     <div class="form-group col-md-6">
                        <label>Foto Pengurus</label>
                        <input type="file" class="form-control" name="foto" accept=".jpg,.jpeg,.png">
                     </div>

                     <div class="form-group col-md-6">
                        <label>No. HP / WhatsApp</label>
                        <input type="text" class="form-control" name="no_hp" value="{{ old('no_hp') }}" placeholder="Masukkan Nomor HP" maxlength="15" required>
                     </div>
                     <div class="form-group col-md-6">
                        <label>Program Studi</label>
                        <select name="program_studi_id" class="form-control" required>
                           <option value="">-- Pilih Program Studi --</option>
                           @foreach ($prodi as $item)
                           <option value="{{ $item->id }}" {{ old('program_studi_id') == $item->id ? 'selected' : '' }}>{{ $item->program_studi }}
                           </option>
                           @endforeach
                        </select>
                     </div>

                     <div class="form-group col-md-6">
                        <label>Divisi</label>
                        <select name="divisi_id" class="form-control" required>
                           <option value="">-- Pilih Divisi --</option>
                           @foreach ($divisi as $item)
                           <option value="{{ $item->id }}" {{ old('divisi_id') == $item->id ? 'selected' : '' }}>{{ $item->nama_divisi }}</option>
                           @endforeach
                        </select>
                     </div>
                     <div class="form-group col-md-6">
                        <label>Jabatan</label>
                        <select name="jabatan_id" class="form-control" required>
                           <option value="">-- Pilih Jabatan --</option>
                           @foreach ($jabatan as $item)
                           <option value="{{ $item->id }}" {{ old('jabatan_id') == $item->id ? 'selected' : '' }}> {{ $item->nama_jabatan }}</option>
                           @endforeach
                        </select>
                     </div>
                     <div class="form-group col-md-6">
                        <label>Angkatan</label>
                        <input type="number" class="form-control" name="angkatan" value="{{ old('angkatan') }}" placeholder="Contoh: 2024" min="1901" max="2155" required>
                     </div>
                     <div class="form-group col-md-6">
                        <label> Akun Tiktok</label>
                        <input type="url" class="form-control" name="url_tiktok" value="{{ old('url_tiktok') }}" placeholder=" https://www.tiktok.com/@username">
                     </div>
                     <div class="form-group col-md-6">
                        <label> Akun Instagram</label>
                        <input type="url" class="form-control" name="url_instagram" value="{{ old('url_instagram') }}" placeholder="https://www.instagram.com/username">
                     </div>
                     
                     <div class="form-group col-md-6">
                        <label> Akun Facebook</label>
                        <input type="url" class="form-control" name="url_facebook" value="{{ old('url_facebook') }}" placeholder="https://www.facebook.com/username">
                     </div>
                     <div class="form-group col-md-6">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                           <option value="">-- Pilih Status --</option>
                           <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}> Aktif </option>
                           <option value="Nonaktif" {{ old('status') == 'Nonaktif' ? 'selected' : '' }}> Nonaktif </option>
                        </select>
                     </div>
                  </div>
                  <div class="mt-3 mb-3 text-right">
                     <button type="submit" class="btn btn-success"> <i class="fas fa-save"></i> Save </button>
                     <button type="reset" class="btn btn-danger"><i class="fas fa-sync"></i> Reset </button>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection