<x-main-layout title="Data Gaji Pegawai">
    <div class="card">
        <div class="card-body">

            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h5 class="card-title mb-2">Data Gaji Pegawai</h5>
                    <p class="card-subtitle text-muted mb-0">Informasi gaji dan kenaikan berkala pegawai</p>
                </div>
                <a href="{{ route('gaji-pegawai.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus me-md-1"></i>
                    <span class="d-none d-sm-inline-block">Tambah Data</span>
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

            <div class="table-responsive mt-3 rounded">
                <table class="table">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th>Pegawai</th>
                            <th>Gaji Sekarang</th>
                            <th>Tanggal Kenaikan Terakhir</th>
                            <th>Jadwal Kenaikan Selanjutnya</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($gajiPegawai as $item)
                            <tr>
                                <td class="text-center">
                                    {{ $loop->iteration + ($gajiPegawai->currentPage() - 1) * $gajiPegawai->perPage() }}
                                </td>
                                    <td>
                                    <span class="fw-medium">{{ $item->pegawai->nama }}</span>
                                    <div class="text-muted small">NIP: {{ $item->pegawai->nip }}</div>
                                </td>
                                <td>Rp. {{ number_format((float) $item->gaji_sekarang, 0, ',', '.') }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal_kenaikan_gaji)->format('d F Y') }}
                                </td>
                                <td>
                                    @php
                                        $last = \Carbon\Carbon::parse($item->tanggal_kenaikan_gaji);
                                        $next = $last->copy()->addYears(2);
                                    @endphp
                                    <span class="badge bg-label-info">{{ $next->format('d F Y') }}</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-row gap-1">
                                        <a href="{{ route('gaji-pegawai.edit', $item->id) }}"
                                        class="btn btn-sm btn-outline-warning" title="Edit Data">
                                        <i class="bx bx-edit-alt"></i>
                                    </a>

                                    <button type="button"
                                        onclick="openPrintModal('{{ route('gaji-pegawai.print', $item->id) }}', '{{ $next->format('Y-m-d') }}')"
                                        class="btn btn-sm btn-outline-secondary" title="Cetak Surat">
                                        <i class="bx bx-printer"></i>
                                    </button>

                                    {{-- Delete button if needed, or keep hidden --}}
                                    <form action="{{ route('gaji-pegawai.destroy', $item->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Hapus data gaji ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i
                                                class="bx bx-trash"></i></button>
                                    </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">Data gaji pegawai belum tersedia</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer with Pagination -->
            <div class="pt-4 d-flex justify-content-end">
                {{ $gajiPegawai->links() }}
            </div>

        </div>
    </div>

    <!-- Print Modal -->
    <div class="modal fade" id="modalPrint" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="formPrint" action="" method="POST" target="_blank">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Cetak Surat Pemberitahuan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nomor Surat</label>
                            <input type="text" name="nomor_surat" class="form-control"
                                placeholder="Contoh: 800/123/Set/2026" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Dasar Peraturan</label>
                            <input type="text" name="dasar_peraturan" class="form-control"
                                placeholder="Contoh: Pasal 1 Peraturan Pemerintah Nomor 10 Tahun 2024 tanggal 26 Januari 2024"
                                value="Pasal 1 Peraturan Pemerintah Nomor 10 Tahun 2024 tanggal 26 Januari 2024"
                                required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nomor SK Dinas</label>
                                <input type="text" name="nomor_sk" class="form-control"
                                    placeholder="Contoh: 822.1/..." required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal SK Dinas</label>
                                <input type="date" name="tanggal_sk" class="form-control">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Masa Kerja (Tahun)</label>
                                <div class="input-group">
                                    <input type="number" name="masa_kerja_tahun" class="form-control"
                                        placeholder="Tahun" min="0">
                                    <span class="input-group-text">Tahun</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Kenaikan Selanjutnya</label>
                                <input type="date" name="tanggal_gaji_baru" id="tanggal_gaji_baru"
                                    class="form-control">
                                <div class="form-text">Tanggal kenaikan gaji yang akan datang.</div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"
                            onclick="setTimeout(() => { $('#modalPrint').modal('hide'); }, 1000);">
                            <i class="bx bx-printer me-1"></i> Cetak PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function openPrintModal(url, nextDate) {
                // Set form action
                document.getElementById('formPrint').action = url;

                // Set next date if available, otherwise clear
                if (nextDate) {
                    // Format: YYYY-MM-DD
                    // Assumes nextDate is passed as YYYY-MM-DD string
                    document.getElementById('tanggal_gaji_baru').value = nextDate;
                } else {
                    document.getElementById('tanggal_gaji_baru').value = '';
                }

                // Show modal
                var myModal = new bootstrap.Modal(document.getElementById('modalPrint'));
                myModal.show();
            }
        </script>
    @endpush

</x-main-layout>
