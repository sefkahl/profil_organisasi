@extends('layouts.master')
@section('title', 'Tambah Agenda')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 text-secondary">
                <div class="card">
                    <div class="card-header">
                        <a href="{{ route('agenda.index') }}" class="btn btn-primary"><i class="fas fa-arrow-left"></i>
                            Kembali</a>
                        <form method="POST" action="{{ route('agenda.store') }}">
                            @csrf
                            <div class="form-row mt-3">
                                <div class="form-group col-md-6">
                                    <label>Nama Agenda</label>
                                    <input type="text" class="form-control" name="nama_agenda" value="{{ old('nama_agenda') }}" placeholder="Masukkan Nama Agenda">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Tanggal Mulai</label>
                                    <input type="date" class="form-control" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Tanggal Selesai</label>
                                    <input type="date" class="form-control" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Waktu Mulai</label>
                                    <input type="time" class="form-control" name="waktu_mulai" value="{{ old('waktu_mulai') }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Waktu Selesai</label>
                                    <input type="time" class="form-control" name="waktu_selesai" value="{{ old('waktu_selesai') }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Lokasi</label>
                                    <input type="text" class="form-control" name="lokasi" value="{{ old('lokasi') }}" placeholder="Masukkan Lokasi Kegiatan">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Warna Agenda</label>
                                    <input type="color" class="form-control" name="warna" value="{{ old('warna', '#3c8dbc') }}" style="height: 38px;">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Status</label>
                                    <select class="form-control" name="status">
                                        <option value="">--Pilih S--</option>
                                        <option value="Akan Datang" {{ old('status', 'Akan Datang') == 'Akan Datang' ? 'selected' : '' }}>Akan  Datang</option>
                                        <option value="Sedang Berlangsung" {{ old('status') == 'Sedang Berlangsung' ? 'selected' : '' }}>Sedang  Berlangsung</option>
                                        <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>Selesai </option>
                                    </select>
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Deskripsi / Keterangan</label>
                                    <textarea class="form-control" name="deskripsi" rows="4" placeholder="Masukkan Keterangan Agenda">{{ old('deskripsi') }}</textarea>
                                </div>
                            </div>
                            <div class="mt-3 mb-3 text-right">
                                <button type="submit" class="btn btn-success"> <i class="fas fa-save"></i> Save</button>
                                <button type="reset" class="btn btn-danger"> <i class="fas fa-sync"></i> Reset</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
