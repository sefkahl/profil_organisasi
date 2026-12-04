@extends('layouts.master')
@section('title', 'Data Divisi')
@section('content')

<div class="container-fluid">
   <div class="col-md-12">
      <div class="card">
         <div class="card-header">
            <a href="{{route ('header.create')}}" class="btn btn-success"><i class="fas fa-plus-circle"> Tambah</i></a>
         </div>
         <div class="card-body">
            <table class="table table-bordered table-hover">
               <thead>
                  <tr>
                     <th width="5%">No</th>
                     <th>Nama Organisasi</th>
                     <th>Nama Universitas</th>
                     <th>Judul Header</th>
                     <th>Deskripsi</th>
                     <th>Foto Header</th>
                     <th>Profil</th>
                     <th>status</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse ($header as $key => $item)

                  <tr>
                     <td>{{ $key + 1}}</td>
                     <td> {{$item->nama_organisasi }} </td>
                     <td> {{$item->nama_universitas}} </td>
                     <td> {{$item->judul_header}} </td>
                     <td>{{Str::limit($item->deskripsi_header, 30, '...')}}
                     @if (strlen($item->deskripsi_header) > 30)
                     <a href="#" data-toggle="modal" data-target="#deskripsi_header{{ $item->id}}">
                        Selengkapnya
                     </a>
                     @endif
                     </td>
                     <td> {{$item->gambar_header}} </td>
                     <td> {{$item->profil_header}} </td>
                     <td> {{$item->sattus}} </td>
                  </tr>

                  <div class="modal fade" id="deskripsi_header{{ $item->id }}">
                     <div class="modal-dialog">
                        <div class="modal-content">

                           <div class="modal-header">
                              <h5 class="modal-title">Deskripsi Divisi</h5>
                              <button type="button" class="close" data-dismiss="modal">
                                 <span>&times;</span>
                              </button>
                           </div>

                           <div class="modal-body">
                              {{ $item->deskripsi_header }}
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

@endsection