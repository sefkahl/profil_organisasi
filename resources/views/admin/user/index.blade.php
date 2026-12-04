
@extends('layouts.master')
@section('title', 'Data User')
@section('content')
<div class="container-fluid">
   <div class="col-md-12">
      <div class="card">
         <div class="card-header">
            <a href="{{ route('user.create') }}" class="btn btn-success">
               <i class="fas fa-plus-circle"></i> Tambah
            </a>
         </div>
         <div class="card-body">
            <table id="example1" class="table table-bordered table-hover">
               <thead>
                  <tr>
                     <th width="7%" class="text-center">No</th>
                     <th width="25%">Username</th>
                     <th>Email</th>
                     <th width="15%">Role</th>
                     <th width="15%" class="text-center">Action</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse ($user as $key => $item)
                  <tr>
                     <td class="text-center">{{ $key + 1 }}</td>
                     <td>{{ $item->username }}</td>
                     <td>{{ $item->email }}</td>
                     <td>
                        @if($item->role == 'admin')
                           <span class="badge badge-primary">Admin</span>
                        @else
                           <span class="badge badge-info">Petugas</span>
                        @endif
                     </td>
                     <td class="text-center">
                        <a href="{{ route('user.edit', $item->id) }}" class="btn btn-warning">
                           <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('user.destroy', $item->id) }}" method="POST" class="d-inline form-hapus">
                           @csrf
                           @method('DELETE')
                           <button type="button" class="btn btn-danger btn-hapus"
                              data-jenis="User"
                              data-nama="{{ $item->username }}">
                              <i class="fas fa-trash"></i>
                           </button>
                        </form>
                     </td>
                  </tr>
                  @empty
                  <tr>
                     <td colspan="5" class="text-center">
                        Belum ada data user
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
