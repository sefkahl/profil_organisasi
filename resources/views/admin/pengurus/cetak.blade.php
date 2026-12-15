<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-print"></i> Cetak Data Pengurus
            </h3>
        </div>

        <div class="card-body">

            <div class="text-center mb-4">
                <h4><strong>DATA PENGURUS ORGANISASI</strong></h4>
                <h5>HIMPUNAN MAHASISWA PROGRAM STUDI</h5>
                <h5>D-III KOMPUTERISASI AKUNTANSI</h5>
                <h5>UNIVERSITAS IMELDA MEDAN</h5>
                <hr>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <strong>Nama Laporan:</strong> Data Pengurus
                </div>
                <div class="col-6 text-right">
                    <strong>Tanggal Cetak:</strong> {{ date('d-m-Y') }}
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th>Foto</th>
                            <th>Nama Pengurus</th>
                            <th>NIM</th>
                            <th>Prodi</th>
                            <th>Divisi</th>
                            <th>Jabatan</th>
                            <th>Angkatan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pengurus as $key => $item)
                        <tr>
                            <td class="text-center">{{ $key + 1 }}</td>

                            <td class="text-center">
                                @if ($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}"
                                         width="35" height="35"
                                         class="rounded-circle">
                                @else
                                    
                                @endif
                            </td>

                            <td>{{ $item->nama_lengkap }}</td>
                            <td>{{ $item->nim }}</td>
                            <td>{{ $item->programStudi->program_studi ?? '-' }}</td>
                            <td>{{ $item->divisi->nama_divisi ?? '-' }}</td>
                            <td>{{ $item->jabatan->nama_jabatan ?? '-' }}</td>
                            <td class="text-center">{{ $item->angkatan }}</td>
                            <td class="text-center">{{ $item->status }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">
                                Belum ada data pengurus.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<script type="text/javascript"> 
  window.addEventListener("load", window.print());
</script>