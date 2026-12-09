@extends('layouts.master')
@section('title', 'Data Berita')
@section('content')
<div class="container-fluid">
   <div class="col-md-12">
      <div class="card">
         <div class="card-header">
            <a href="{{ route('berita.create') }}" class="btn btn-success"><i class="fas fa-plus-circle"></i> Tambah</a>
         </div>
         <div class="card-body">
            <div class="table-resposive">
            <table class="table table-bordered table-hover">
               <thead>
                  <tr>
                     <th width="5%">No</th>
                     <th>Gambar</th>
                     <th>Judul Berita</th>
                     <th>Isi Berita</th>
                     <th>Penulis</th>
                     <th>Tanggal Publikasi</th>
                     <th>Status</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse ($berita as $key => $item)
                     <tr>
                        <td>{{ $key + 1 }}</td>
                        <td class="text-center">
                           @if ($item->gambar)
                              <img src="{{ asset('storage/' . $item->gambar) }}"width="80" height="60"style="object-fit: cover;" class="rounded">
                           @else
                              <span class="badge badge-secondary">Tidak Ada Gambar</span>
                           @endif
                        </td>
                        <td>{{ $item->judul_berita }}</td>
                        <td>
                           {{ Str::limit($item->isi_berita, 30, '...') }}
                           @if (strlen($item->isi_berita) > 30)
                              <a href="#" data-toggle="modal" data-target="#isi{{ $item->id }}">Selengkapnya</a>
                           @endif
                        </td>
                        <td>{{ $item->penulis ?? '-' }}</td>
                        <td>{{ $item->tanggal_publikasi }}</td>
                        <td>
                           @if ($item->status == 'Publikasi')
                              <span class="badge badge-success">Publikasi</span>
                           @else
                              <span class="badge badge-warning">Draft</span>
                           @endif
                        </td>
                        <td class="text-center">
                           <a href="{{ route('berita.edit', $item->id) }}" class="btn btn-warning"><i class="fas fa-edit"></i> </a>
                           <form action="{{ route('berita.destroy', $item->id) }}" method="POST" class="d-inline form-hapus">
                              @csrf
                              @method('DELETE')
                              <button type="button" class="btn btn-danger btn-hapus"data-jenis="Berita" data-nama="{{ $item->judul_berita }}"><i class="fas fa-trash"></i> </button>
                           </form>
                        </td>
                     </tr>
                     <div class="modal fade" id="isi{{ $item->id }}" tabindex="-1" role="dialog">
                        <div class="modal-dialog modal-lg" role="document">
                           <div class="modal-content">
                              <div class="modal-header">
                                 <h5 class="modal-title">Isi Berita</h5>
                                 <button type="button" class="close" data-dismiss="modal"><span>&times;</span> </button>
                              </div>
                              <div class="modal-body">
                                 <h5>{{ $item->judul_berita }}</h5>
                                 <p>{{ $item->isi_berita }}</p>
                              </div>
                              <div class="modal-footer">
                                 <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                              </div>
                           </div>
                        </div>
                     </div>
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
</div>
@endsection
