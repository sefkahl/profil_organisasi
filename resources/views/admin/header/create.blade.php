
@extends('layouts.master')
@section('title', 'Tambah Header')
@section('content')

<style>
    .header-form {
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 5px;
    }

    .header-form .card-header {
        background: #fff;
        border-bottom: 1px solid #eee;
        padding: 18px 22px;
    }

    .header-form .card-body {
        padding: 25px;
    }

    .header-title {
        font-size: 19px;
        font-weight: 600;
        color: #343a40;
        margin-bottom: 5px;
    }

    .header-subtitle {
        font-size: 13px;
        color: #858b92;
        margin-bottom: 0;
    }

    .form-section-title {
        font-size: 14px;
        font-weight: 600;
        color: #343a40;
        border-bottom: 1px solid #eee;
        padding-bottom: 12px;
        margin-bottom: 20px;
    }

    .header-form label {
        font-size: 13px;
        font-weight: 600;
        color: #495057;
    }

    .header-form .form-control {
        font-size: 13px;
        border-radius: 4px;
        border-color: #ced4da;
        height: 39px;
    }

    .header-form textarea.form-control {
        height: auto;
    }

    .header-form .form-control:focus {
        border-color: #80bdff;
        box-shadow: none;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-note {
        font-size: 11px;
        color: #9299a2;
        margin-top: 5px;
    }

    .upload-area {
        border: 1px dashed #ced4da;
        border-radius: 4px;
        padding: 18px;
        background: #fafafa;
    }

    .upload-area i {
        font-size: 23px;
        color: #6c757d;
        margin-bottom: 8px;
    }

    .upload-area p {
        font-size: 12px;
        color: #858b92;
        margin-bottom: 0;
    }

    .form-actions {
        border-top: 1px solid #eee;
        padding-top: 20px;
        margin-top: 10px;
    }

    @media(max-width: 767px) {
        .header-form .card-body {
            padding: 17px;
        }
    }
</style>

<div class="container-fluid">

    <!-- Judul halaman -->
    <div class="mb-3">
        <h5 class="font-weight-bold mb-1">Tambah Data Header</h5>
        <p class="text-muted small">
            Tambahkan informasi header untuk halaman utama website organisasi.
        </p>
    </div>

    <div class="card header-form shadow-sm">

        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <div class="header-title">Formulir Header Website</div>
                    <p class="header-subtitle">
                        Lengkapi seluruh informasi header di bawah ini.
                    </p>
                </div>

                <a href="#" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>

            </div>
        </div>

        <div class="card-body">

            <form>

                <!-- Informasi organisasi -->
                <div class="form-section-title">
                    <i class="fas fa-university mr-2 text-secondary"></i>
                    Informasi Organisasi
                </div>

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Organisasi</label>
                            <input type="text" class="form-control"
                                placeholder="Masukkan nama organisasi">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Universitas</label>
                            <input type="text" class="form-control"
                                placeholder="Masukkan nama universitas">
                        </div>
                    </div>

                </div>

                <!-- Konten header -->
                <div class="form-section-title mt-3">
                    <i class="fas fa-align-left mr-2 text-secondary"></i>
                    Konten Header
                </div>

                <div class="form-group">
                    <label>Judul Header</label>
                    <input type="text" class="form-control"
                        placeholder="Masukkan judul yang ditampilkan pada halaman utama">
                </div>

                <div class="form-group">
                    <label>Deskripsi Header</label>
                    <textarea class="form-control" rows="4"
                        placeholder="Masukkan deskripsi singkat organisasi"></textarea>
                </div>

                <!-- Media -->
                <div class="form-section-title mt-4">
                    <i class="fas fa-images mr-2 text-secondary"></i>
                    Media dan Profil
                </div>

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Foto Header</label>
                            <div class="upload-area">
                                <div class="text-center">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p>Pilih gambar untuk header website</p>
                                </div>
                                <input type="file" class="form-control-file mt-3">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Profil Header</label>
                            <textarea class="form-control" rows="4"
                                placeholder="Masukkan informasi profil header"></textarea>
                        </div>
                    </div>

                </div>

                <!-- Status -->
                <div class="form-section-title mt-3">
                    <i class="fas fa-toggle-on mr-2 text-secondary"></i>
                    Pengaturan Tampilan
                </div>

                <div class="form-group col-md-4 px-0">
                    <label>Status Header</label>
                    <select class="form-control">
                        <option value="">-- Pilih Status --</option>
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                    <small class="form-note">
                        Tentukan apakah header ditampilkan pada website.
                    </small>
                </div>

                <!-- Tombol -->
                <div class="form-actions d-flex justify-content-end">

                    <button type="reset" class="btn btn-outline-secondary btn-sm mr-2">
                        <i class="fas fa-sync-alt mr-1"></i> Reset
                    </button>

                    <button type="button" class="btn btn-success btn-sm px-4">
                        <i class="fas fa-save mr-1"></i> Simpan Data
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
