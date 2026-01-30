<x-main-layout>
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <h4 class="fw-bold mb-1">Profile Settings</h4>
                <p class="text-muted mb-0">Manage your account settings and preferences</p>
            </div>
        </div>

        <div class="row">
            <!-- Profile Information -->
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <i class="bx bx-user me-2"></i>
                        <h5 class="mb-0">Profile Information</h5>
                    </div>
                    <div class="card-body">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>

            <!-- Update Password -->
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <i class="bx bx-lock me-2"></i>
                        <h5 class="mb-0">Update Password</h5>
                    </div>
                    <div class="card-body">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            <!-- Delete Account -->
            <div class="col-12 mb-4">
                <div class="card border-danger">
                    <div class="card-header d-flex align-items-center bg-danger">
                        <i class="bx bx-trash text-white me-2"></i>
                        <h5 class="mb-0 text-white">Delete Account</h5>
                    </div>
                    <div class="card-body">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>