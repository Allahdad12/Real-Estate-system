<section class="profile-section">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-bottom">
            <h2 class="h4 mb-0">
                <i class="fas fa-lock me-2 text-primary"></i>
                {{ __('Update Password') }}
            </h2>
            <p class="text-muted small mb-0">
                {{ __('Ensure your account is using a long, random password to stay secure.') }}
            </p>
        </div>

        <div class="card-body">
            <form method="post" action="{{ route('password.update') }}">
                @csrf
                @method('put')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Current Password') }}</label>
                        <div class="input-group">
                            <input id="update_password_current_password" 
                                   name="current_password" 
                                   type="password" 
                                   class="form-control @error('current_password') is-invalid @enderror" 
                                   autocomplete="current-password">
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ __('New Password') }}</label>
                        <div class="input-group">
                            <input id="update_password_password" 
                                   name="password" 
                                   type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   autocomplete="new-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ __('Confirm Password') }}</label>
                        <div class="input-group">
                            <input id="update_password_password_confirmation" 
                                   name="password_confirmation" 
                                   type="password" 
                                   class="form-control @error('password_confirmation') is-invalid @enderror" 
                                   autocomplete="new-password">
                            @error('password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                @if (session('status') === 'password-updated')
                    <div class="alert alert-success mt-3">
                        <i class="fas fa-check me-1"></i>
                        {{ __('Password updated successfully!') }}
                    </div>
                @endif

                <div class="mt-4 pt-3 border-top">
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-1"></i>
                            {{ __('Save Changes') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>