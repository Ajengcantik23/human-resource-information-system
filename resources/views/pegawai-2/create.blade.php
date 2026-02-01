<x-main-layout title="Tambah Data Pegawai">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h4 class="card-title">Form Input Data Pegawai</h4>
                <p class="card-subtitle text-muted">
                    Lengkapi data pegawai dengan benar
                </p>
            </div>
            <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">
                <i class="bx bx-chevron-left"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            <form action="{{ route('pegawai.store') }}" method="POST">
                @csrf

                {{-- Row 1 --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Pegawai</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                            value="{{ old('nama') }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">NIP</label>
                        <input type="text" id="nip" name="nip"
                            class="form-control @error('nip') is-invalid @enderror" value="{{ old('nip') }}"
                            required>
                        @error('nip')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Row 2 --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Jabatan</label>
                        <input type="text" name="jabatan" class="form-control @error('jabatan') is-invalid @enderror"
                            value="{{ old('jabatan') }}" required>
                        @error('jabatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Unit Kerja</label>
                        <input type="text" name="unit_kerja"
                            class="form-control @error('unit_kerja') is-invalid @enderror"
                            value="{{ old('unit_kerja') }}" required>
                        @error('unit_kerja')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Row 3 --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Pangkat</label>
                        <input type="text" name="pangkat" class="form-control @error('pangkat') is-invalid @enderror"
                            value="{{ old('pangkat') }}">
                        @error('pangkat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Golongan</label>
                        <input type="text" name="golongan"
                            class="form-control @error('golongan') is-invalid @enderror" value="{{ old('golongan') }}">
                        @error('golongan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Row 4 --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir"
                            class="form-control @error('tempat_lahir') is-invalid @enderror"
                            value="{{ old('tempat_lahir') }}">
                        @error('tempat_lahir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir"
                            class="form-control @error('tanggal_lahir') is-invalid @enderror"
                            value="{{ old('tanggal_lahir') }}">
                        @error('tanggal_lahir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Row 5 --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Gaji Pokok Awal</label>
                        <input type="number" name="gaji_pokok"
                            class="form-control @error('gaji_pokok') is-invalid @enderror" value="{{ old('gaji_pokok') }}" required>
                        @error('gaji_pokok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">TMT Gaji</label>
                        <input type="date" name="tmt_gaji"
                            class="form-control @error('tmt_gaji') is-invalid @enderror" value="{{ old('tmt_gaji') }}">
                        @error('tmt_gaji')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Action --}}
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save"></i> Simpan Data
                    </button>
                </div>

            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            // NIP hanya angka
            document.getElementById('nip')?.addEventListener('input', e => {
                e.target.value = e.target.value.replace(/\D/g, '').substring(0, 18);
            });
        </script>
    @endpush
</x-main-layout>
