
@extends('layouts.master')
@section('title', 'Tentang Kami')
@section('content')

<div class="container-fluid">
   
   <div class="col-lg-12">
      <div class="card">
         <div class="card-header">
            <a href="{{ route('profil-organisasi.create') }}" class="btn btn-success">
               <i class="fas fa-plus-circle"></i> Tambah
            </a>
         </div>

         <div class="card-body">
            <div class="table-responsive">
            <table class="table table-bordered table-hover">
               <thead>
                  <tr>
                     <th width="5%">No</th>
                     <th>Foto</th>
                     <th>Sejarah</th>
                     <th>Visi</th>
                     <th>Misi</th>
                     <th>Tujuan</th>
                     <th>Action</th>
                  </tr>
               </thead>

               <tbody>
                  @forelse ($profil as $key => $item)
                     <tr>
                        <td>{{ $key + 1 }}</td>
                        <td class="text-center">
                        @if ($item->foto)
                        <img src="{{ asset('storage/' . $item->foto) }}" width="30" height="30" class="rounded-circle">
                        @else
                        <span class="text-muted">Tidak ada foto</span>
                        @endif
                        <td>
                           {{ Str::limit($item->sejarah, 20, '...') }}
                           @if (strlen($item->sejarah) > 20)
                              <a href="#" data-toggle="modal" data-target="#sejarah{{ $item->id }}">Selengkapnya</a>
                           @endif
                        </td>
                        <td>
                           {{ Str::limit($item->visi, 20, '...') }}
                           @if (strlen($item->visi) > 20)
                              <a href="#" data-toggle="modal" data-target="#visi{{ $item->id }}">Selengkapnya</a>
                           @endif
                        </td>
                        <td>
                           {{ Str::limit($item->misi, 20, '...') }}
                           @if (strlen($item->misi) > 20)
                              <a href="#" data-toggle="modal" data-target="#misi{{ $item->id }}">Selengkapnya</a>
                           @endif
                        </td>
                        <td>
                           {{ Str::limit($item->tujuan, 30, '...') }}
                           @if (strlen($item->tujuan) > 30)
                              <a href="#" data-toggle="modal" data-target="#tujuan{{ $item->id }}">Selengkapnya</a>
                           @endif
                        </td>
                        <td class="text-center">
                           <a href="{{ route('profil-organisasi.edit', $item->id) }}" class="btn btn-warning">
                              <i class="fas fa-edit"></i>
                           </a>
                           <form action="{{ route('profil-organisasi.destroy', $item->id) }}" method="POST" class="d-inline form-hapus">
                              @csrf
                              @method('DELETE')

                              <button type="button" class="btn btn-danger btn-hapus"
                                 data-jenis="Profil Organisasi"
                                 data-nama="Profil Organisasi">
                                 <i class="fas fa-trash"></i>
                              </button>
                           </form>
                        </td>
                     </tr>

                     <!-- Modal Sejarah -->
                     <div class="modal fade" id="sejarah{{ $item->id }}" tabindex="-1" role="dialog">
                        <div class="modal-dialog modal-lg" role="document">
                           <div class="modal-content">
                              <div class="modal-header">
                                 <h5 class="modal-title">Sejarah Organisasi</h5>
                                 <button type="button" class="close" data-dismiss="modal">
                                    <span>&times;</span>
                                 </button>
                              </div>
                              <div class="modal-body">
                                 {{ $item->sejarah }}
                              </div>
                           </div>
                        </div>
                     </div>

                     <!-- Modal Visi -->
                     <div class="modal fade" id="visi{{ $item->id }}" tabindex="-1" role="dialog">
                        <div class="modal-dialog modal-lg" role="document">
                           <div class="modal-content">
                              <div class="modal-header">
                                 <h5 class="modal-title">Visi Organisasi</h5>
                                 <button type="button" class="close" data-dismiss="modal">
                                    <span>&times;</span>
                                 </button>
                              </div>
                              <div class="modal-body">
                                 {{ $item->visi }}
                              </div>
                           </div>
                        </div>
                     </div>

                     <!-- Modal Misi -->
                     <div class="modal fade" id="misi{{ $item->id }}" tabindex="-1" role="dialog">
                        <div class="modal-dialog modal-lg" role="document">
                           <div class="modal-content">
                              <div class="modal-header">
                                 <h5 class="modal-title">Misi Organisasi</h5>
                                 <button type="button" class="close" data-dismiss="modal">
                                    <span>&times;</span>
                                 </button>
                              </div>
                              <div class="modal-body">
                                 {{ $item->misi }}
                              </div>
                           </div>
                        </div>
                     </div>

                     <!-- Modal Tujuan -->
                     <div class="modal fade" id="tujuan{{ $item->id }}" tabindex="-1" role="dialog">
                        <div class="modal-dialog modal-lg" role="document">
                           <div class="modal-content">
                              <div class="modal-header">
                                 <h5 class="modal-title">Tujuan Organisasi</h5>
                                 <button type="button" class="close" data-dismiss="modal">
                                    <span>&times;</span>
                                 </button>
                              </div>
                              <div class="modal-body">
                                 {{ $item->tujuan }}
                              </div>
                           </div>
                        </div>
                     </div>

                  @empty
                     <tr>
                        <td colspan="6" class="text-center">Belum Ada Data</td>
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
