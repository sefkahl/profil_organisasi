@extends('layouts.master')
@section('title', 'Galeri')
@section('content')
<div class="container-fluid">
   <div class="col-md-12">
      <div class="card">
         <div class="card-header">
            <a href="{{ route('galeri.create') }}" class="btn btn-success"> <i class="fas fa-plus-circle"></i> Tambah </a>
         </div>
         <div class="card-body">
            <table class="table table-bordered table-hover" id="tabel1">
               <thead>
                  <tr>
                     <th width="5%">No</th>
                     <th>Gambar</th>
                     <th>Judul Galeri</th>
                     <th>Keterangan</th>
                     <th>Tanggal Kegiatan</th>
                     <th>Status</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse ($galeri as $key => $item)
                     <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>
                           <img src="{{ asset('storage/' . $item->gambar) }}" width="100" height="70"style="object-fit: cover;"alt="Gambar Galeri">
                        </td>

                        <td>{{ $item->judul_galeri }}</td>
                        <td>
                           {{ Str::limit($item->keterangan, 30, '...') }}
                           @if (strlen($item->keterangan ?? '') > 30)
                              <a href="#" data-toggle="modal" data-target="#keterangan{{ $item->id }}">Selengkapnya</a>
                           @endif
                        </td>
                        <td>{{ $item->tanggal_kegiatan }}</td>
                        <td>
                           @if ($item->status == 'Aktif')
                              <span class="badge badge-success">Aktif</span>
                           @else
                              <span class="badge badge-dark">Tidak Aktif</span>
                           @endif
                        </td>
                        <td class="text-center"><a href="{{ route('galeri.edit', $item->id) }}" class="btn btn-warning"><i class="fas fa-edit"></i></a>
                           <form action="{{ route('galeri.destroy', $item->id) }}" method="POST" class="d-inline form-hapus">
                              @csrf
                              @method('DELETE')
                              <button type="button" class="btn btn-danger btn-hapus" data-jenis="Galeri"data-nama="{{ $item->judul_galeri }}"><i class="fas fa-trash"></i></button>
                           </form>
                        </td>
                     </tr>
                  @empty
                     <tr>
                        <td colspan="7" class="text-center">Belum Ada Data</td>
                     </tr>
                  @endforelse
               </tbody>
            </table>
         </div>
      </div>
   </div>
</div>

@endsection
