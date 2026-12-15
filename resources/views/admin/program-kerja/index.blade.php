
@extends('layouts.master')
@section('title', 'Program Kerja')
@section('content')

<div class="container-fluid">
   <div class="col-md-12">
      <div class="card">
         <div class="card-header">
            <a href="{{ route('program-kerja.create') }}" class="btn btn-success">
               <i class="fas fa-plus-circle"></i> Tambah
            </a>
         </div>

         <div class="card-body">
            <table id="tabel1" class="table table-bordered table-hover">
               <thead>
                  <tr>
                     <th width="5%">No</th>
                     <th>Nama Program Kerja</th>
                     <th>Deskripsi</th>
                     <th>Tujuan</th>
                     <th>Tanggal Pelaksanaan</th>
                     <th>Lokasi</th>
                     <th>Status</th>
                     <th>Action</th>
                  </tr>
               </thead>

               <tbody>
                  @forelse ($program_kerja as $key => $item)
                     <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item->nama_program }}</td>

                        <td>
                           {{ Str::limit($item->deskripsi, 30, '...') }}
                           @if (strlen($item->deskripsi) > 30)
                              <a href="#" data-toggle="modal" data-target="#deskripsi{{ $item->id }}">Selengkapnya</a>
                           @endif
                        </td>

                        <td>
                           {{ Str::limit($item->tujuan, 30, '...') }}
                           @if (strlen($item->tujuan) > 30)
                              <a href="#" data-toggle="modal" data-target="#tujuan{{ $item->id }}">Selengkapnya</a>
                           @endif
                        </td>

                        <td>{{ $item->tanggal_pelaksanaan }}</td>
                        <td>{{ $item->lokasi }}</td>

                        <td>
                           @if ($item->status == 'Selesai')
                              <span class="badge badge-success">Selesai</span>
                           @elseif ($item->status == 'Berlangsung')
                              <span class="badge badge-info">Berlangsung</span>
                           @else
                              <span class="badge badge-dark">Direncanakan</span>
                           @endif
                        </td>

                        <td class="text-center">
                           <a href="{{ route('program-kerja.edit', $item->id) }}" class="btn btn-warning">
                              <i class="fas fa-edit"></i>
                           </a>

                           <form action="{{ route('program-kerja.destroy', $item->id) }}" method="POST" class="d-inline form-hapus">
                              @csrf
                              @method('DELETE')

                              <button type="button" class="btn btn-danger btn-hapus"
                                 data-jenis="Program Kerja"
                                 data-nama="{{ $item->nama_program }}">
                                 <i class="fas fa-trash"></i>
                              </button>
                           </form>
                        </td>
                     </tr>
                  @empty
                     <tr>
                        <td colspan="8" class="text-center">Belum Ada Data</td>
                     </tr>
                  @endforelse
               </tbody>
            </table>
         </div>
      </div>
   </div>
</div>

@endsection
