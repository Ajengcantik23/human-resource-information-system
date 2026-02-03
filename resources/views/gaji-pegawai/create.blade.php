<x-main-layout title="Tambah Gaji Pegawai">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
             <div>
                <h4 class="card-title">Tambah Data Gaji Pegawai</h4>
                <p class="card-subtitle text-muted">Hubungkan data gaji dengan pegawai yang belum memiliki record gaji.</p>
            </div>
             <a href="{{ route('gaji-pegawai.index') }}" class="btn btn-secondary">
                <i class="bx bx-chevron-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('gaji-pegawai.store') }}" method="POST">
                @csrf
                
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label">Pilih Pegawai <span class="text-danger">*</span></label>
                        <select name="pegawai_id" class="form-select @error('pegawai_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Pegawai --</option>
                            @forelse ($pegawai as $p)
                                <option value="{{ $p->id }}" {{ old('pegawai_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama }} - {{ $p->nip }}
                                </option>
                            @empty
                                <option disabled>Semua pegawai sudah memiliki data gaji</option>
                            @endforelse
                        </select>
                        @error('pegawai_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if($pegawai->isEmpty())
                            <div class="form-text text-warning">
                                Tips: Jika nama tidak ada, berarti pegawai tersebut sudah memiliki data gaji.
                            </div>
                        @endif
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Gaji Sekarang (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="gaji_sekarang" class="form-control @error('gaji_sekarang') is-invalid @enderror" 
                                value="{{ old('gaji_sekarang') }}" placeholder="Contoh: 5000000" min="0" required>
                             @error('gaji_sekarang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Kenaikan Terakhir (TMT) <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_kenaikan_gaji" class="form-control @error('tanggal_kenaikan_gaji') is-invalid @enderror" 
                            value="{{ old('tanggal_kenaikan_gaji') }}" required>
                         <div class="form-text">Tanggal kenaikan selanjutnya akan otomatis dihitung 2 tahun dari tanggal ini.</div>
                        @error('tanggal_kenaikan_gaji')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Nominal Kenaikan (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="jumlah_kenaikan" class="form-control @error('jumlah_kenaikan') is-invalid @enderror" 
                                value="{{ old('jumlah_kenaikan') }}" placeholder="Contoh: 100000" min="0" required>
                             @error('jumlah_kenaikan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary" {{ $pegawai->isEmpty() ? 'disabled' : '' }}>
                        <i class="bx bx-save"></i> Simpan Data
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-main-layout>
