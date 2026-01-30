@props(['title' => 'Login'])

<x-admin-layout :title="$title">
    <div class="container-xxl">
        <div
            class="authentication-wrapper authentication-basic container-p-y d-flex justify-content-center align-items-center min-vh-100">
            <div class="authentication-inner w-100" style="max-width: 420px;">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4 pb-2">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-auth.css') }}">
    @endpush
</x-admin-layout>
