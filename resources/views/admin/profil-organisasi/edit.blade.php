
@extends('layouts.master')
@section('title', 'Edit Profil Organisasi')
@section('content')

<div class="container-fluid">
   <div class="row">
      <div class="col-md-12 text-secondary">
         <div class="card">
            <div class="card-header">
               <a href="{{ route('profil-organisasi.index') }}" class="btn btn-primary">
                  <i class="fas fa-arrow-left"></i> Kembali
               </a>

               <form method="POST" action="{{ route('profil-organisasi.update', $profil->id) }}" enctype="multipart/form-data">
                  @csrf
                  @method('PUT')

                  <div class="form-row mt-3">
                     <div class="form-group col-md-6">
                        <label>Foto Background</label> <small class="text-success ml-3">Pilih Foto Untuk backgroung Tentang Kami</small>
                        <input type="file" class="form-control" name="foto" accept=".jpg,.jpeg,.png">
                        <small>Pilih foto jika ingin mengganti foto. File JPG, JPEG, PNG.</small>
                     </div>
                     <div class="form-group col-md-6">
                        <label>Foto Sejarah </label> <small class="text-success ml-3">Pilih Foto Untuk Sejarah Organisasi</small>
                        <input type="file" class="form-control" name="foto_sejarah" accept=".jpg,.jpeg,.png">
                        <small>Pilih foto jika ingin mengganti foto. File JPG, JPEG, PNG.</small>
                     </div>
                     <div class="form-group col-md-12">
                        <label>Sejarah Organisasi</label>
                        <textarea name="sejarah" class="form-control" rows="5"
                           placeholder="Masukkan Sejarah Organisasi" maxlength="5000" required>{{ old('sejarah', $profil->sejarah) }}</textarea>
                     </div>
                     <div class="form-group col-md-12">
                        <label>Visi Organisasi</label>
                        <textarea name="visi" class="form-control" rows="4"
                           placeholder="Masukkan Visi Organisasi" maxlength="2000" required>{{ old('visi', $profil->visi) }}</textarea>
                     </div>
                        <div class="card-body pad col-md-12">
                        <label for="label">Misi Organisasi</label>
                        <textarea class="textarea" name="misi" placeholder="Masukan Misi Organisasi" maxlength="2000" required style="width: 100%; height: 100px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 3px;">{{ old('misi', $profil->misi)}}</textarea>
                        </div>
                     <div class="form-group col-md-12">
                        <label>Tujuan Organisasi</label>
                        <textarea name="tujuan" class="form-control" rows="4"
                           placeholder="Masukkan Tujuan Organisasi" maxlength="2000" required>{{ old('tujuan', $profil->tujuan) }}</textarea>
                     </div>
                  </div>
                  <div class="mt-3 mb-3 text-right">
                     <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Update
                     </button>

                     <a href="{{ route('profil-organisasi.index') }}" class="btn btn-danger">
                        <i class="fas fa-times"></i> Batal
                     </a>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>

@endsection
