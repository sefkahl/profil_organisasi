@extends('layouts.master')
@section('title', 'Tambah Data')
@section('content')
<div class="container-fluid">
   <div class="row">
      <div class="col-md-6 text-secondary">
         <div class="card">
            <div class="card-header">
               <a href="{{ route('divisi.index') }}" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Kembali</a>
              <form method="POST" action="{{ route('divisi.store') }}">
                  @csrf
                  <div class="form-row mt-3">
                     <div class="form-group col-md-6">
                        <label for="username">Nama Divisi</label>
                        <input type="text" class="form-control" name="nama_divisi" value="{{old('nama_divisii')}}" placeholder="Masukan Nama Divisi" >
                     </div>
                     <div class="form-group col-md-6">
                        <label for="role"></i>Keterangan</label>
                        <input type="text" class="form-control" name="deskripsi" value="{{old('deskripsi')}}" placeholder="Keterangan">
                     </div>
                  </div>
                  <div class="mt-3 mb-3 text-right">
                     <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save</button>
                     <button type="reset" class="btn btn-danger"><i class="fas fa-sync"></i> Reset</button>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection 