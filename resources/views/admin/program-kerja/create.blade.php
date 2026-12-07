@extends('layouts.master')
@section('title', 'Tambah Program Kerja')
@section('content')

<div class="container-fluid">
   <div class="row">
      <div class="col-12 text-secondary">
         <div class="card">
            <div class="card-header">
               <a href="{{ route('program-kerja.index') }}" class="btn btn-primary">
                  <i class="fas fa-arrow-left"></i> Kembali
               </a>

               <form method="POST" action="{{ route('program-kerja.store') }}">
                  @csrf

                  <div class="form-row mt-3">
                     <div class="form-group col-md-6">
                        <label>Nama Program Kerja</label>
                        <input type="text" class="form-control" name="nama_program" value="{{ old('nama_program') }}" placeholder="Masukkan Nama Program Kerja" required>
                     </div>

                     <div class="form-group col-md-6">
                        <label>Tanggal Pelaksanaan</label>
                        <input type="date" class="form-control" name="tanggal_pelaksanaan" value="{{ old('tanggal_pelaksanaan') }}" required>
                     </div>

                     <div class="form-group col-md-6">
                        <label>RUANG</label>
                        <input type="text" class="form-control" name="lokasi" value="{{ old('lokasi') }}" placeholder="Masukkan Lokasi Pelaksanaan" required>
                     </div>

                     <div class="form-group col-md-6">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                           <option value="">-- Pilih Status --</option>
                           <option value="Direncanakan" {{ old('status') == 'Direncanakan' ? 'selected' : '' }}>Direncanakan</option>
                           <option value="Berlangsung" {{ old('status') == 'Berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                           <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                     </div>

                     <div class="form-group col-md-12">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4" placeholder="Masukkan Deskripsi Program Kerja" required>{{ old('deskripsi') }}</textarea>
                     </div>

                     <div class="form-group col-md-12">
                        <label>Tujuan</label>
                        <textarea name="tujuan" class="form-control" rows="4" placeholder="Masukkan Tujuan Program Kerja" required>{{ old('tujuan') }}</textarea>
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

@endsection