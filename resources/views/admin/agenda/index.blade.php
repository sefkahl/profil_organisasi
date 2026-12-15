@extends('layouts.master')
@section('title', 'Agenda Kegiatan')
@section('content')
<div class="container-fluid">
   <div class="col-md-12">
      <div class="card">
         <div class="card-header">
            <a href="{{route('agenda.create')}}" class="btn btn-success"><i class="fas fa-plus-circle"></i> Tambah</a>
             <a href="{{ route('agenda.calender') }}" class="btn btn-dark float-right"><i class="fas fa-calendar-check"></i></i> Lihat Kalender </a>
         </div>
         <div class="card-body">
            <div class="table-responsive">
            <table id="tabel1" class="table table-bordered table-hover">
               <thead>
                  <tr>
                     <th>No</th>
                     <th>Nama Agenda</th>
                     <th>Tgl Mulai</th>
                     <th>Tgl Selesai</th>
                     <th>Waktu Mulai</th>
                     <th>Waktu Selesai</th>
                     <th>Lokasi</th>
                     <th>Status</th>
                     <th>Deskripsi</th>
                     {{-- <th>Warna</th> --}}
                     <th>Aksi</th>
                  </tr>
               </thead>
               
               <tbody>
                  @forelse ($agenda as $key=> $item )
                     <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td>{{$item->nama_agenda}}</td>
                        <td>{{$item->tanggal_mulai}}</td>
                        <td>{{$item->tanggal_selesai}}</td>
                        <td>{{$item->waktu_mulai}}</td>
                        <td>{{$item->waktu_selesai}}</td>
                        <td>{{$item->lokasi}}</td>
                        <td>{{$item->status}}</td>
                        <td>{{$item->deskripsi}}</td>
                       <td class="text-center">
                        <a href="{{route ('agenda.edit', $item->id)}}" class="btn btn-warning"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('agenda.destroy', $item->id) }}" method="POST" class="d-inline form-hapus">
                           @csrf
                           @method('DELETE')
                           <button type="button" class="btn btn-danger btn-hapus" data-jenis="Nama Agenda" data-nama="{{ $item->nama_agenda }}"> <i class="fas fa-trash"></i> </button>
                        </form>
                     </td>
                     </tr>
                  @empty
                     <tr>
                     <td colspan="3" class="text-center">
                        Belum ada data 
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