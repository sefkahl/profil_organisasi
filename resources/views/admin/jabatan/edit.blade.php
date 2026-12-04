@extends('layouts.master')
@section('title', 'Edit Data')
@section('content')
<div class="container-fluid">
   <div class="row">
      <div class="col-6 text-secondary">
         <div class="card">
            <div class="card-header">
               <a href="{{ route('jabatan.index') }}" class="btn btn-primary"> <i class="fas fa-arrow-left"></i> Kembali </a>
               <form method="POST" action="{{ route('jabatan.update', $prodi->id) }}">
                  @csrf
                  @method('PUT')
                  <div class="form-row mt-3">
                     <div class="form-group col-md-12">
                        <label for="nama_jabatan">Nama Program Studi</label>
                        <input type="text" class="form-control" name="nama_jabatan" value="{{ old('nama_jabatan', $prodi->nama_jabatan) }}" placeholder="Nama Program Studi" required>
                     </div>
                     <div class="form-group col-md-12">
                        <label for="katerangan">Nama Program Studi</label>
                        <input type="text" class="form-control" name="katerangan" value="{{ old('katerangan', $prodi->nama_jabatan) }}" placeholder="Nama Program Studi" required>
                     </div>
                  </div>
                  <div class="mt-3 mb-3 text-right">
                     <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Update </button>
                     <button type="reset" class="btn btn-danger"> <i class="fas fa-sync"></i> Reset </button>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection