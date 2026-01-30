<x-auth-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="text-center mb-4">
        <p class="text-muted mb-1">Sistem Informasi Kepegawaian</p>
        <h5 class="fw-bold">Dinas Tenaga Kerja dan Transmigrasi</h5>
    </div>

    <form id="formAuthentication" action="{{ route('login') }}" method="POST">
        {{-- PENTING: Menambahkan token CSRF untuk keamanan --}}
        @csrf

        {{-- PERBAIKAN: Menampilkan error login umum --}}
        @if ($errors->any())
            <div class="alert alert-danger py-2" role="alert">
                Email atau password salah. Silakan coba lagi.
            </div>
        @endif

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-group input-group-merge">
                <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                {{-- PERBAIKAN: Tambah old() dan validasi error --}}
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                    name="email" placeholder="Masukkan Email Anda" value="{{ old('email') }}" required autofocus>
            </div>
        </div>


        <div class="mb-3 form-password-toggle">
            <div class="d-flex justify-content-between">
                <label class="form-label" for="password">Password</label>
                {{-- PERBAIKAN: Menggunakan named route dan ganti bahasa --}}
                <a href="{{ route('password.request') }}">
                    <small>Lupa Password?</small>
                </a>
            </div>
            <div class="input-group input-group-merge">
                <input type="password" id="password" class="form-control" name="password" placeholder="••••••••"
                    required />
                <span class="input-group-text cursor-pointer">
                    <i class="bx bx-hide"></i>
                </span>
            </div>
        </div>

        <div class="mb-3">
            <div class="form-check">
                {{-- PERBAIKAN: Ganti bahasa --}}
                <input class="form-check-input" type="checkbox" id="remember-me" name="remember">
                <label class="form-check-label" for="remember-me">
                    Ingat Saya
                </label>
            </div>
        </div>

        <div class="mb-3">
            {{-- PERBAIKAN: Ganti bahasa --}}
            <button class="btn btn-primary d-grid w-100 fw-bold" type="submit">
                Masuk
            </button>
        </div>
    </form>

    <div class="text-center my-3 position-relative">
        <hr class="m-0">
        <span class="bg-white px-2 position-absolute top-50 start-50 translate-middle text-muted small">atau</span>
    </div>

    <p class="text-center mt-3">
        <span>Belum memiliki akun?</span>
        <a href="{{ route('register') }}" class="fw-semibold text-primary">
            Registrasi disini
        </a>
    </p>
</x-auth-layout>
