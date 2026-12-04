@extends('layouts.master')
@section('title', 'Data Progrma Studi')
@section('content')
<div class="container-fluid">
   <div class="col-md-8">
      <div class="card">
         <div class="card-header">
            <a href="{{ route('programstudi.create') }}" class="btn btn-success"> <i class="fas fa-plus-circle"></i> Tambah </a>
         </div>
         <div class="card-body">
            <table id="example1" class="table table-bordered table-hover">
               <thead>
                  <tr>
                     <th width="5%" class="text-center">No</th>
                     <th>Progam Studi</th>
                     <th class="text-center">Action</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse ($prodi as $key => $item)
                  <tr>
                     <td class="text-center">{{ $key + 1 }}</td>
                     <td>{{ $item->program_studi }}</td>
                     <td class="text-center">
                        <a href="{{route ('programstudi.edit', $item->id)}}" class="btn btn-warning"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('programstudi.destroy', $item->id) }}" method="POST" class="d-inline form-hapus">
                           @csrf
                           @method('DELETE')
                           <button type="button" class="btn btn-danger btn-hapus" data-jenis="Prodi" data-nama="{{ $item->program_studi }}"> <i class="fas fa-trash"></i> </button>
                        </form>
                     </td>
                  </tr>
                  @empty
                  <tr>
                     <td colspan="3" class="text-center">Belum ada data</td>
                  </tr>
                  @endforelse
               </tbody>
            </table>
         </div>
      </div>
   </div>
</div>
@endsection