@extends('layouts.master')
@section('title', 'Data Header')
@section('content')

<div class="container-fluid">
   <div class="col-md-12">
      <div class="card">
         <div class="card-header">
            <a href="{{ route('header.create') }}" class="btn btn-success">
               <i class="fas fa-plus-circle"></i> Tambah
            </a>
         </div>

         <div class="card-body">
            <div class="table-responsive">
            <table id="example1" class="table table-bordered table-hover">
               <thead>
                  <tr>
                     <th width="5%">No</th>
                     <th>Nama Profil Organisasi</th>
                     <th>Nama Universitas</th>
                     <th>Judul Header</th>
                     <th>Deskripsi</th>
                     <th>Foto Header</th>
                     <th>Foto Profil</th>
                     <th>Status</th>
                     <th>Action</th>
                  </tr>
               </thead>

               <tbody>
                  @forelse ($header as $key => $item)
                  <tr>
                     <td>{{ $key + 1 }}</td>
                     <td>{{ $item->nama_organisasi }}</td>
                     <td>{{ $item->nama_universitas }}</td>
                     <td>{{ $item->judul_header }}</td>

                     <td>
                        {{ Str::limit($item->deskripsi_header, 30, '...') }}

                        @if (strlen($item->deskripsi_header ?? '') > 30)
                        <a href="#" data-toggle="modal" data-target="#deskripsi_header{{ $item->id }}">
                           Selengkapnya
                        </a>
                        @endif
                     </td>

                     <td class="text-center">
                        @if ($item->gambar_header)
                        <img src="{{ asset('storage/' . $item->gambar_header) }}" width="30" height="30" class="rounded" alt="Header">
                        @else
                        <span class="text-muted">Tidak ada gambar</span>
                        @endif
                     </td>

                     <td class="text-center">
                        @if ($item->gambar_profil)
                        <img src="{{ asset('storage/' . $item->gambar_profil) }}" width="30" height="30" class="rounded" alt="Profil">
                        @else
                        <span class="text-muted">Tidak ada gambar</span>
                        @endif
                     </td>
                     <td>
                        @if ($item->status == 'Aktif')
                        <span class="badge badge-success">Aktif</span>
                        @else
                        <span class="badge badge-danger">Nonaktif</span>
                        @endif
                     </td>

                     <td class="text-center">
                        <a href="{{ route('header.edit', $item->id) }}" class="btn btn-warning">
                           <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('header.destroy', $item->id) }}" method="POST" class="d-inline form-hapus">
                           @csrf
                           @method('DELETE')

                           <button type="button" class="btn btn-danger btn-hapus"
                              data-jenis="Nama Organisasi"
                              data-nama="{{ $item->nama_organisasi }}">
                              <i class="fas fa-trash"></i>
                           </button>
                        </form>
                     </td>
                  </tr>

                  @empty
                  <tr>
                     <td colspan="10" class="text-center">
                        Belum ada data Header.
                     </td>
                  </tr>
                  @endforelse
               </tbody>
            </table>
            </div>

            @foreach ($header as $item)
            <div class="modal fade" id="deskripsi_header{{ $item->id }}">
               <div class="modal-dialog">
                  <div class="modal-content">
                     <div class="modal-header">
                        <h5 class="modal-title">Deskripsi Header</h5>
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
            @endforeach

         </div>
      </div>
   </div>
</div>

@endsection