<x-main-layout title="Edit Gaji Pegawai">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
             <div>
                <h4 class="card-title">Edit Data Gaji Pegawai</h4>
                <p class="card-subtitle text-muted">Perbarui data gaji pegawai.</p>
            </div>
             <a href="{{ route('gaji-pegawai.index') }}" class="btn btn-secondary">
                <i class="bx bx-chevron-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('gaji-pegawai.update', $gajiPegawai->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label">Pegawai <span class="text-danger">*</span></label>
                        <select name="pegawai_id" class="form-select @error('pegawai_id') is-invalid @enderror" required>
                            {{-- Show currently selected employee --}}
                            <option value="{{ $gajiPegawai->pegawai_id }}" selected>
                                {{ $gajiPegawai->pegawai->nama }} - {{ $gajiPegawai->pegawai->nip }}
                            </option>
                            
                            {{-- Optionally show others if you want to switch employee (not recommended for edit usually) --}}
                            @foreach ($pegawai as $p)
                                @if($p->id != $gajiPegawai->pegawai_id && !$p->gajiPegawai)
                                    <option value="{{ $p->id }}" {{ old('pegawai_id') == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama }} - {{ $p->nip }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        @error('pegawai_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Gaji Sekarang (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="gaji_sekarang" class="form-control @error('gaji_sekarang') is-invalid @enderror" 
                                value="{{ old('gaji_sekarang', $gajiPegawai->gaji_sekarang) }}" min="0" required>
                             @error('gaji_sekarang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Kenaikan Terakhir (TMT) <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_kenaikan_gaji" class="form-control @error('tanggal_kenaikan_gaji') is-invalid @enderror" 
                            value="{{ old('tanggal_kenaikan_gaji', \Carbon\Carbon::parse($gajiPegawai->tanggal_kenaikan_gaji)->format('Y-m-d')) }}" required>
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
                                value="{{ old('jumlah_kenaikan', $gajiPegawai->jumlah_kenaikan) }}" min="0" required>
                             @error('jumlah_kenaikan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                         <div class="form-text">Nominal ini akan ditambahkan ke "Gaji Sekarang" untuk menghitung "Gaji Baru" saat dicetak.</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save"></i> Perbarui Data
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-main-layout>
