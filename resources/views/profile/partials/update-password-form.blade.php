<section>
    <header class="mb-4">
        <h5 class="mb-1">Update Password</h5>
        <p class="text-muted small mb-0">Ensure your account is using a long, random password to stay secure.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <!-- Current Password -->
        <div class="mb-3">
            <label for="update_password_current_password" class="form-label">Current Password</label>
            <div class="input-group input-group-merge">
                <input type="password" 
                       class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" 
                       id="update_password_current_password" 
                       name="current_password" 
                       autocomplete="current-password">
                <span class="input-group-text cursor-pointer toggle-password">
                    <i class="bx bx-hide"></i>
                </span>
            </div>
            @error('current_password', 'updatePassword')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- New Password -->
        <div class="mb-3">
            <label for="update_password_password" class="form-label">New Password</label>
            <div class="input-group input-group-merge">
                <input type="password" 
                       class="form-control @error('password', 'updatePassword') is-invalid @enderror" 
                       id="update_password_password" 
                       name="password" 
                       autocomplete="new-password">
                <span class="input-group-text cursor-pointer toggle-password">
                    <i class="bx bx-hide"></i>
                </span>
            </div>
            @error('password', 'updatePassword')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label">Confirm Password</label>
            <div class="input-group input-group-merge">
                <input type="password" 
                       class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" 
                       id="update_password_password_confirmation" 
                       name="password_confirmation" 
                       autocomplete="new-password">
                <span class="input-group-text cursor-pointer toggle-password">
                    <i class="bx bx-hide"></i>
                </span>
            </div>
            @error('password_confirmation', 'updatePassword')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary">
                <i class="bx bx-save me-1"></i>Update Password
            </button>

            @if (session('status') === 'password-updated')
                <p class="text-success mb-0 small" id="password-saved-message">
                    <i class="bx bx-check-circle me-1"></i>Password updated successfully.
                </p>
            @endif
        </div>
    </form>
</section>

@push('scripts')
<script>
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(toggle => {
        toggle.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bx-hide');
                icon.classList.add('bx-show');
            } else {
                input.type = 'password';
                icon.classList.remove('bx-show');
                icon.classList.add('bx-hide');
            }
        });
    });

    // Auto hide success message
    @if (session('status') === 'password-updated')
        setTimeout(() => {
            const message = document.getElementById('password-saved-message');
            if (message) {
                message.style.transition = 'opacity 0.5s';
                message.style.opacity = '0';
                setTimeout(() => message.remove(), 500);
            }
        }, 3000);
    @endif
</script>
@endpush