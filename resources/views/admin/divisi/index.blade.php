@extends('layouts.master')
@section('title', 'Data Divisi')
@section('content')
<div class="container-fluid">
   <div class="col-md-12">
      <div class="card">
         <div class="card-header">
            <a href="{{ route('divisi.create') }}" class="btn btn-success"> <i class="fas fa-plus-circle"></i> Tambah </a>
         </div>
         <div class="card-body">
            <div class="table-responsive">
            <table id="example1" class="table table-bordered table-hover">
               <thead>
                  <tr>
                     <th width="7%" class="text-center">No</th>
                     <th width="30%">Nama Divisi</th>
                     <th>Deskripsi</th>
                     <th class="text-center">Action</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse ($divisi as $key => $item)
                  <tr>
                     <td class="text-center">{{ $key + 1 }}</td>
                     <td>{{ $item->nama_divisi }}</td>
                     <td>
                        {{ Str::limit($item->deskripsi,x 30, '...') }}

                        @if(strlen($item->deskripsi) > 30)
                        <a href="#" data-toggle="modal"
                           data-target="#deskripsi{{ $item->id }}">
                           Selengkapnya
                        </a>
                        @endif
                     </td>
                     <td class="text-center">
                        <a href="{{route ('divisi.edit', $item->id)}}" class="btn btn-warning"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('divisi.destroy', $item->id) }}" method="POST" class="d-inline form-hapus">
                           @csrf
                           @method('DELETE')
                           <button type="button" class="btn btn-danger btn-hapus" data-jenis="Divisi" data-nama="{{ $item->nama_divisi }}"> <i class="fas fa-trash"></i> </button>
                        </form>
                     </td>
                  </tr>
                  <div class="modal fade" id="deskripsi{{ $item->id }}">
                     <div class="modal-dialog">
                        <div class="modal-content">

                           <div class="modal-header">
                              <h5 class="modal-title">Deskripsi Divisi</h5>
                              <button type="button" class="close" data-dismiss="modal">
                                 <span>&times;</span>
                              </button>
                           </div>

                           <div class="modal-body">
                              {{ $item->deskripsi }}
                           </div>

                        </div>
                     </div>
                  </div>
                  @empty
                  <tr>
                     <td colspan="3" class="text-center">
                        Belum ada data divisi
                     </td>
                  </tr>
                  @endforelse
               </tbody>
            </table>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection