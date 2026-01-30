@extends('layouts.app')

@section('title', 'Data Pegawai')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Pegawai</h4>
    <a href="{{ route('pegawai.create') }}" class="btn btn-primary">
        + Tambah Pegawai
    </a>
</div>

{{-- SEARCH --}}
<div class="card mb-3 shadow-sm">
    <div class="card-body">
        <form method="GET" action="{{ route('pegawai.index') }}">
            <div class="row g-2">
                <div class="col-md-10">
                    <input 
                        type="text" 
                        name="search" 
                        class="form-control"
                        placeholder="Cari nama / NIP / jabatan / unit kerja..."
                        value="{{ request('search') }}"
                    >
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary">Search</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- TABLE --}}
<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIP</th>
                    <th>Jabatan</th>
                    <th>Tempat Lahir</th>
                    <th>Tanggal Lahir</th>
                    <th>Pangkat</th>
                    <th>Golongan</th>
                    <th>Unit Kerja</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pegawai as $p)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->nip }}</td>
                    <td>{{ $p->jabatan }}</td>
                    <td>{{ $p->tempat_lahir }}</td>
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($p->tanggal_lahir)->format('d-m-Y') }}
                    </td>
                    <td>{{ $p->pangkat }}</td>
                    <td class="text-center">{{ $p->golongan }}</td>
                    <td>{{ $p->unit_kerja }}</td>
                    <td class="text-center">
                        <a href="#" class="btn btn-sm btn-warning">Edit</a>
                        <a href="#" class="btn btn-sm btn-danger"
                           onclick="return confirm('Yakin hapus data pegawai?')">
                           Hapus
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center text-muted">
                        Data pegawai belum tersedia
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
