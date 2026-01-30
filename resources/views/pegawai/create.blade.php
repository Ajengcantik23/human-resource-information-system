@extends('layouts.app')

@section('title', 'Tambah Pegawai')

@section('content')
<h4 class="mb-4">Tambah Pegawai</h4>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('pegawai.store') }}" method="POST">
            @csrf

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Pegawai</label>
                    <input type="text" name="nama" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">NIP</label>
                    <input type="text" name="nip" class="form-control">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Pangkat</label>
                    <input type="text" name="pangkat" class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Golongan</label>
                    <input type="text" name="golongan" class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Jabatan</label>
                    <input type="text" name="jabatan" class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Unit Kerja</label>
                <input type="text" name="unit_kerja" class="form-control">
            </div>

            <div class="text-end">
                <button class="btn btn-secondary">Batal</button>
                <button class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
