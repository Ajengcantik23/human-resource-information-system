<x-auth-layout title="Buat Akun Baru">
    <div class="text-center mb-4">
        {{-- PERUBAHAN: Teks judul lebih spesifik --}}
        <h4 class="fw-bold mb-1">Buat Akun Baru 👋</h4>
        <p class="text-muted mb-1">Sistem Informasi dan Manajemen PKL</p>
        <h5 class="fw-bold">Dinas Tenaga Kerja dan Transmigrasi</h5>
    </div>

    <form id="formAuthentication" action="{{ route('register') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="bx bx-user"></i></span>
                {{-- PERBAIKAN: Tambah old() dan @error --}}
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                    name="name" placeholder="Masukkan Nama Anda" value="{{ old('name') }}" required autofocus>
            </div>
            {{-- PERBAIKAN: Menampilkan pesan error validasi --}}
            @error('name')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                {{-- PERBAIKAN: Hapus autofocus, tambah old() dan @error --}}
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                    name="email" placeholder="Masukkan Email Anda" value="{{ old('email') }}" required>
            </div>
            @error('email')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3 form-password-toggle">
            <label class="form-label" for="password">Password</label>
            <div class="input-group input-group-merge">
                <input type="password" id="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" placeholder="••••••••" required />
                <span class="input-group-text cursor-pointer">
                    <i class="bx bx-hide"></i>
                </span>
            </div>
            @error('password')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3 form-password-toggle">
            <label class="form-label" for="password_confirmation">Password</label>
            <div class="input-group input-group-merge">
                <input type="password" id="password_confirmation" class="form-control" name="password_confirmation"
                    placeholder="••••••••" required />
                <span class="input-group-text cursor-pointer">
                    <i class="bx bx-hide"></i>
                </span>
            </div>
        </div>

        <div class="mb-3">
            <button class="btn btn-primary d-grid w-100 fw-bold" type="submit">
                Daftar Akun
            </button>
        </div>
    </form>

    <div class="text-center my-3 position-relative">
        <hr class="m-0">
        <span class="bg-white px-2 position-absolute top-50 start-50 translate-middle text-muted small">atau</span>
    </div>

    <p class="text-center mt-3">
        <span>Sudah memiliki akun?</span>
        <a href="{{ route('login') }}" class="fw-semibold text-primary">
            Login disini
        </a>
    </p>
</x-auth-layout>
