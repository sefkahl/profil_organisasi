@extends('layouts.master')
@section('title', 'Data Jabatan')
@section('content')
<div class="container-fluid">
   <div class="col-md-12">
      <div class="card">
         <div class="card-header">
            <a href="{{ route('jabatan.create') }}" class="btn btn-success"> <i class="fas fa-plus-circle"></i> Tambah </a>
         </div>
         <div class="card-body">
            <div class="table-responsive">
            <table id="example1" class="table table-bordered table-hover">
               <thead>
                  <tr>
                     <th width="7%" class="text-center">No</th>
                     <th width="30%">Nama Jabatan</th>
                     <th>keterangan</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse ($jabatan as $key => $item)
                  <tr>
                     <td class="text-center">{{ $key + 1 }}</td>
                     <td>{{ $item->nama_jabatan }}</td>
                     <td>
                        {{ Str::limit($item->keterangan, 30, '...') }}

                        @if(strlen($item->keterangan) > 30)
                        <a href="#" data-toggle="modal"
                           data-target="#keterangan{{ $item->id }}">
                           Selengkapnya
                        </a>
                        @endif
                     </td>
                     <td class="text-center">
                        <a href="{{route ('jabatan.edit', $item->id)}}" class="btn btn-warning"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('jabatan.destroy', $item->id) }}" method="POST" class="d-inline form-hapus">
                           @csrf
                           @method('DELETE')
                           <button type="button" class="btn btn-danger btn-hapus" data-jenis="Jabatan" data-nama="{{ $item->nama_jabatan }}"> <i class="fas fa-trash"></i> </button>
                        </form>
                     </td>
                  </tr>
                  <div class="modal fade" id="keterangan{{ $item->id }}">
                     <div class="modal-dialog">
                        <div class="modal-content">

                           <div class="modal-header">
                              <h5 class="modal-title">Keterangan Jabtan</h5>
                              <button type="button" class="close" data-dismiss="modal">
                                 <span>&times;</span>
                              </button>
                           </div>

                           <div class="modal-body">
                              {{ $item->keterangan }}
                           </div>

                        </div>
                     </div>
                  </div>
                  @empty
                  <tr>
                     <td colspan="3" class="text-center">
                        Belum ada data jabatan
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