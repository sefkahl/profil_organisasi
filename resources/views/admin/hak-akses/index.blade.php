@extends('layouts.master')
@section('title', 'Hak Akses')
@section('content')
<div class="container-fluid">
   <div class="col-md-12">
      <div class="card">
         <div class="card-header">
            <a href="{{ route('hak-akses.create') }}" class="btn btn-success"><i class="fas fa-plus-circle"></i> Tambah Role</a>
         </div>
         <div class="card-body">
            <div class="table-responsive">
               <table id="tabel1" class="table table-bordered table-hover">
                  <thead>
                     <tr>
                        <th width="5%">No</th>
                        <th>Nama Role</th>
                        <th> Pengguna</th>
                        <th>Keterangan</th>
                        <th width="30%">Daftar Menu</th>
                        <th>Jumlah Hak Akses</th>
                        <th>Action</th>
                     </tr>
                  </thead>
                  <tbody>
                     @forelse ($roles as $key => $role)
                     <tr>
                        <td>{{ $key + 1 }}</td>
                        <td><strong>{{ $role->nama_role }}</strong></td>
                        <td><span class="badge badge-warning ">{{$role->users_count}} Pengguna</span></td>
                        <td>{{ $role->keterangan ?? '-' }}</td>
                        <td>@forelse ($role->permissions as $permission)<span class="badge badge-primary mb-1">{{ $permission->nama_menu }}</span>
                           @empty <span class="text-muted">Belum ada menu</span> @endforelse
                        </td>
                        <td><span class="badge badge-success"> {{ $role->permissions->count() }} Menu</span></td>
                        <td> <a href="{{ route('hak-akses.edit', $role->id) }}" class="btn btn-warning btn-sm"> <i class="fas fa-edit"></i>Edit</a>
                           @if ($role->id != 6)
                           <form action="{{ route('hak-akses.destroy', $role->id) }}" method="POST" class="d-inline form-hapus">
                              @csrf
                              @method('DELETE')
                              <button type="button" class="btn btn-danger btn-sm btn-hapus" data-jenis="Role" data-nama="{{ $role->nama_role }},  {{ $role->users_count }} pengguna"> <i class="fas fa-trash"></i>Hapus</button>
                           </form>
                           @endif
                        </td>
                     </tr>
                     @empty
                     <tr>
                        <td colspan="6" class="text-center"> Belum ada data Role.</td>
                     </tr>
                     @endforelse
                  </tbody>
               </table>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
@endsection