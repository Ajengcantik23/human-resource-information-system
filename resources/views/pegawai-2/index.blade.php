<x-main-layout>
    <div class="card">
        <div class="card-body">
            {{-- alert succes --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                    </button>
                </div>
            @endif

            <!-- Header -->
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h5 class="card-title mb-2">Data Pegawai</h5>
                    <p class="card-subtitle text-muted mb-0">Kelola Data Pegawai Dinas Tenaga Kerja dan Transmigrasi</p>
                </div>
                <a class="btn btn-primary" href="{{ route('pegawai.create') }}">
                    <i class="bx bx-plus me-md-1"></i>
                    <span class="d-none d-sm-inline-block">Tambah Pegawai</span>
                </a>
            </div>

            <!-- Controls -->
            <div class="d-flex justify-content-center flex-column flex-md-row gap-2 align-items-center mt-4">
                <form method="GET"
                    class="d-flex justify-content-between flex-column flex-md-row gap-2 w-100 align-items-center">

                    {{-- Per Page --}}
                    <div class="d-flex align-items-center gap-2">
                        <span>Show</span>
                        <select name="per_page" class="form-select form-select-sm" style="width: auto;"
                            onchange="this.form.submit()">
                            @foreach ([10, 25, 50, 100] as $size)
                                <option value="{{ $size }}"
                                    {{ request('per_page', 10) == $size ? 'selected' : '' }}>
                                    {{ $size }}
                                </option>
                            @endforeach
                        </select>
                        <span>entries</span>
                    </div>

                    {{-- Search --}}
                    <div class="ms-md-auto d-flex align-items-center gap-2">
                        <span>Search:</span>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Cari pegawai..." onchange="this.form.submit()">
                    </div>

                </form>

            </div>

            <!-- Table -->
            <div class="table-responsive mt-3 rounded">
                <table class="table">
                    <thead class="bg-light">
                        <tr>
                            <th>No</th>
                            <th>Pegawai</th>
                            <th>Jabatan</th>
                            <th>Pangkat</th>
                            <th>Golongan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pegawai as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>
                                    <span class="fw-medium">{{ $item->nama }}</span>
                                    <div class="text-muted small">NIP: {{ $item->nip }}</div>
                                </td>
                                <td>{{ $item->jabatan }}</td>
                                <td>{{ $item->pangkat }}</td>
                                <td>{{ $item->golongan }}</td>
                                <td>
                                    <div class="d-flex gap-2 align-items-center">
                                        <!-- Edit -->
                                        <a href="{{ route('pegawai.edit', $item->id) }}"
                                            class="btn btn-outline-primary btn-sm d-flex gap-2 align-items-center">
                                            <i class="bx bx-edit"></i>
                                            <span class="d-none d-sm-inline-block">Edit</span>
                                        </a>

                                        <!-- Detail -->
                                        <button type="button"
                                            class="btn btn-outline-success btn-sm d-flex gap-2 align-items-center btn-detail"
                                            data-bs-toggle="modal" data-bs-target="#modalDetail"
                                            data-nama="{{ $item->nama }}" data-nip="{{ $item->nip }}"
                                            data-jabatan="{{ $item->jabatan }}" data-pangkat="{{ $item->pangkat }}"
                                            data-golongan="{{ $item->golongan }}"
                                            data-unit-kerja="{{ $item->unit_kerja }}"
                                            data-tempat-lahir="{{ $item->tempat_lahir }}"
                                            data-tanggal-lahir="{{ $item->tanggal_lahir }}"
                                            data-tmt-gaji="{{ $item->tmt_gaji }}">
                                            <i class="bx bx-show"></i>
                                            <span class="d-none d-sm-inline-block">Detail</span>
                                        </button>

                                        <!-- Delete -->
                                        <button type="button"
                                            class="btn btn-outline-danger btn-sm d-flex gap-2 align-items-center"
                                            data-bs-toggle="modal" data-bs-target="#modalDelete{{ $item->id }}">
                                            <i class="bx bx-trash-alt"></i>
                                            <span class="d-none d-sm-inline-block">Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Delete untuk item ini -->
                            <div class="modal fade" id="modalDelete{{ $item->id }}" tabindex="-1"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger">
                                            <h5 class="modal-title text-white">
                                                <i class="bx bx-trash-alt me-2"></i>Konfirmasi Hapus
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white"
                                                data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="text-center mb-3">
                                                <i class="bx bx-error-circle text-danger"
                                                    style="font-size: 4rem;"></i>
                                            </div>
                                            <p class="text-center mb-0">Apakah Anda yakin ingin menghapus pegawai:</p>
                                            <h6 class="text-center fw-bold mt-2">{{ $item->nama }}</h6>
                                            <p class="text-center text-muted small">NIP: {{ $item->nip }}</p>
                                            <p class="text-center text-muted small mb-0">Data yang dihapus tidak dapat
                                                dikembalikan!</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                <i class="bx bx-x me-1"></i>Batal
                                            </button>
                                            <form action="{{ route('pegawai.destroy', $item->id) }}" method="POST"
                                                style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="bx bx-trash-alt me-1"></i>Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Data pegawai belum tersedia
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Modal Detail -->
            @include('pegawai-2.detail')

            <!-- Footer with Pagination -->
            <div class="pt-4 d-flex justify-content-end">
                {{ $pegawai->links() }}
            </div>
        </div>
    </div>

    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/admin/index.css') }}" />
    @endpush

    @push('scripts')
        @include('pegawai-2.js')
    @endpush
</x-main-layout>
