<x-main-layout>
    <div class="card">
        <div class="card-body">
            {{-- Alert Success --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                     <h5 class="card-title mb-2">Master Data Kenaikan Gaji</h5>
                     <p class="card-subtitle text-muted mb-0">Kelola master data kenaikan gaji berkala</p>
                </div>
                 <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate">
                    <i class="bx bx-plus me-md-1"></i>
                    <span class="d-none d-sm-inline-block">Tambah Data</span>
                </button>
            </div>

            <div class="table-responsive mt-3 rounded">
                <table class="table">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th>Jumlah Kenaikan</th>
                            <th>Status</th>
                            <th width="25%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kenaikanGaji as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>Rp. {{ number_format((float)$item->jumlah_kenaikan, 0, ',', '.') }}</td>
                                <td>
                                    @if($item->status == 'aktif')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id }}">
                                            <i class="bx bx-edit"></i> <span class="d-none d-sm-inline-block">Edit</span>
                                        </button>
                                         <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalDelete{{ $item->id }}">
                                            <i class="bx bx-trash"></i> <span class="d-none d-sm-inline-block">Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                             <div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <form action="{{ route('kenaikan-gaji.update', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Kenaikan Gaji</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Jumlah Kenaikan</label>
                                                    <input type="number" name="jumlah_kenaikan" class="form-control" value="{{ $item->jumlah_kenaikan }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Status</label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="aktif" {{ $item->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                        <option value="tidak aktif" {{ $item->status == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                                    </select>
                                                     <div class="form-text">Jika status <b>Aktif</b> dipilih, data lain otomatis menjadi <b>Tidak Aktif</b>.</div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                             <!-- Delete Modal -->
                            <div class="modal fade" id="modalDelete{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <form action="{{ route('kenaikan-gaji.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-header bg-danger">
                                                 <h5 class="modal-title text-white">Konfirmasi Hapus</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="text-center mb-3">
                                                    <i class="bx bx-error-circle text-danger" style="font-size: 4rem;"></i>
                                                </div>
                                                <p class="text-center">Apakah anda yakin ingin menghapus data kenaikan gaji:</p>
                                                <h5 class="text-center">Rp. {{ number_format((float)$item->jumlah_kenaikan, 0, ',', '.') }}</h5>
                                                <p class="text-center text-muted">Status: {{ ucfirst($item->status) }}</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                             <tr>
                                <td colspan="4" class="text-center">Data tidak tersedia</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Create Modal -->
    <div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('kenaikan-gaji.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Kenaikan Gaji</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Jumlah Kenaikan</label>
                            <input type="number" name="jumlah_kenaikan" class="form-control" placeholder="Contoh: 500000" required>
                        </div>
                        <div class="mb-3">
                             <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="tidak aktif" selected>Tidak Aktif</option>
                                <option value="aktif">Aktif</option>
                            </select>
                            <div class="form-text">Jika status <b>Aktif</b> dipilih, data lain otomatis menjadi <b>Tidak Aktif</b>.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</x-main-layout>
