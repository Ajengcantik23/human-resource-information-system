@extends('layouts.app')

@section('title', 'Edit Pegawai')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Edit Data Pegawai</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control"
                       value="{{ old('nama', $pegawai->nama) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">NIP</label>
                <input type="text" name="nip" class="form-control"
                       value="{{ old('nip', $pegawai->nip) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control"
                       value="{{ old('tempat_lahir', $pegawai->tempat_lahir) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control"
                       value="{{ old('tanggal_lahir', $pegawai->tanggal_lahir) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Pangkat</label>
                <input type="text" name="pangkat" class="form-control"
                       value="{{ old('pangkat', $pegawai->pangkat) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Golongan</label>
                <input type="text" name="golongan" class="form-control"
                       value="{{ old('golongan', $pegawai->golongan) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jabatan</label>
                <input type="text" name="jabatan" class="form-control"
                       value="{{ old('jabatan', $pegawai->jabatan) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Unit Kerja</label>
                <input type="text" name="unit_kerja" class="form-control"
                       value="{{ old('unit_kerja', $pegawai->unit_kerja) }}" required>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
                <button class="btn btn-primary">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
