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
                            <th>Nama Pegawai</th>
                            <th>NIP</th>
                            <th>Gaji Sekarang</th>
                            <th>Tanggal Kenaikan Terakhir</th>
                            <th>Jadwal Kenaikan Selanjutnya</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($gajiPegawai as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration + ($gajiPegawai->currentPage() - 1) * $gajiPegawai->perPage() }}</td>
                                <td>
                                    @if($item->pegawai)
                                        <span class="fw-medium">{{ $item->pegawai->nama }}</span>
                                    @else
                                        <span class="text-danger">Pegawai Terhapus</span>
                                    @endif
                                </td>
                                <td>{{ $item->pegawai->nip ?? '-' }}</td>
                                <td>Rp. {{ number_format((float)$item->gaji_sekarang, 0, ',', '.') }}</td>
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
</x-main-layout>
