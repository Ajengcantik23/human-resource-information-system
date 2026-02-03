<x-main-layout title="Dashboard">
    <div class="row">
        <!-- Statistics Cards -->
        <div class="col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="content-left">
                            <span class="text-muted">Total Pegawai</span>
                            <div class="d-flex align-items-center my-2">
                                <h3 class="mb-0 me-2">{{ $totalPegawai }}</h3>
                            </div>
                            <p class="mb-0 text-muted">Pegawai terdaftar</p>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="bx bx-group bx-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="content-left">
                            <span class="text-muted">Data Gaji</span>
                            <div class="d-flex align-items-center my-2">
                                <h3 class="mb-0 me-2">{{ $totalGajiPegawai }}</h3>
                            </div>
                            <p class="mb-0 text-muted">Record gaji pegawai</p>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-success">
                                <i class="bx bx-wallet bx-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Employees -->
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Pegawai Terbaru</h5>
                    <a href="{{ route('pegawai.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <ul class="p-0 m-0">
                        @forelse($recentPegawai as $pegawai)
                            <li class="d-flex mb-3 pb-3 border-bottom">
                                <div class="avatar flex-shrink-0 me-3">
                                    <span class="avatar-initial rounded bg-label-primary">
                                        {{ substr($pegawai->nama, 0, 1) }}
                                    </span>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <h6 class="mb-0">{{ $pegawai->nama }}</h6>
                                        <small class="text-muted">{{ $pegawai->nip }}</small>
                                    </div>
                                    <div class="user-progress">
                                        <small class="fw-medium">{{ $pegawai->jabatan }}</small>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="text-center text-muted py-4">Belum ada data pegawai</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <!-- Upcoming Salary Increases -->
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Kenaikan Gaji Mendatang</h5>
                    <a href="{{ route('gaji-pegawai.index') }}" class="btn btn-sm btn-outline-success">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <ul class="p-0 m-0">
                        @forelse($upcomingSalaryIncreases as $gaji)
                            @php
                                $nextIncrease = \Carbon\Carbon::parse($gaji->tanggal_kenaikan_gaji)->addYears(2);
                            @endphp
                            <li class="d-flex mb-3 pb-3 border-bottom">
                                <div class="avatar flex-shrink-0 me-3">
                                    <span class="avatar-initial rounded bg-label-success">
                                        <i class="bx bx-trending-up"></i>
                                    </span>
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <h6 class="mb-0">{{ $gaji->pegawai->nama ?? 'N/A' }}</h6>
                                        <small class="text-muted">{{ $gaji->pegawai->nip ?? '-' }}</small>
                                    </div>
                                    <div class="user-progress text-end">
                                        <small
                                            class="fw-medium text-success">{{ $nextIncrease->format('d M Y') }}</small>
                                        <br>
                                        <small class="text-muted">Rp
                                            {{ number_format($gaji->gaji_sekarang, 0, ',', '.') }}</small>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="text-center text-muted py-4">Tidak ada kenaikan gaji dalam 6 bulan ke depan</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>
