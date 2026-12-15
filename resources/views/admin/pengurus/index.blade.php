@extends('layouts.master')
@section('title', 'Data Pengurus')
@section('content')
<div class="container-fluid">
   <div class="col-lg-12">
      <div class="card">
         <div class="card-header">
            <a href="{{ route('pengurus.create') }}" class="btn btn-success"> <i class="fas fa-plus-circle"></i> Tambah </a>
            <a href="{{ route('pengurus.cetak') }}" target="_blank" class="btn btn-secondary float-right"> <i class="fas fa-print"></i> Print </a>
         </div>
         <div class="card-body">
            <div class="table-responsive">
            <table id="tabel1" class="table table-bordered table-hover">
               <thead>
                  <tr>
                     <th width="7%" class="text-center">No</th>
                      <th>Foto</th>
                     <th>Nama Pengurus</th>
                     <th>NIM</th>
                     <th>Prodi</th>
                     <th>Divisi</th>
                     <th>Jabatan</th>
                     <th>Angkatan</th>
                     <th>Status</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse ($pengurus as $key => $item)
                  <tr>
                     
                     <td class="text-center">{{ $key + 1 }}</td>
                      <td class="text-center">
                        @if ($item->foto)
                        <img src="{{ asset('storage/' . $item->foto) }}" width="30" height="30" class="rounded-circle">
                        @else
                        <span class="text-muted">Tidak ada foto</span>
                        @endif
                     </td>
                     <td>{{ $item->nama_lengkap }}</td>
                     <td>{{ $item->nim }}</td>
                    
                     <td>{{ $item->programStudi->program_studi ?? '-' }}</td>
                     <td>{{ $item->divisi->nama_divisi ?? '-' }}</td>
                     <td>{{ $item->jabatan->nama_jabatan ?? '-' }}</td>
                     <td>{{ $item->angkatan }}</td>
                     <td>
                        @if ($item->status == 'Aktif')
                        <span class="badge badge-success">Aktif</span>
                        @else
                        <span class="badge badge-danger">Nonaktif</span>
                        @endif
                     </td>
                     <td class="text-center">
                        <a href="{{ route('pengurus.edit', $item->id) }}" class="btn btn-warning"> <i class="fas fa-edit"></i> </a>
                        <form action="{{ route('pengurus.destroy', $item->id) }}" method="POST" class="d-inline form-hapus">
                           @csrf
                           @method('DELETE')
                           <button type="button" class="btn btn-danger btn-hapus" data-jenis="Nama" data-nama="{{ $item->nama_lengkap }}"><i class="fas fa-trash"></i> </button>
                        </form>
                        {{-- <a href="{{ route('pengurus.detail', $item->id) }}">
                           <i class="fas fa-eye"></i>
                        </a> --}}
                     </td>
                  </tr>
                  @empty
                  <tr>
                     <td colspan="10" class="text-center"> Belum ada data pengurus. </td>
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