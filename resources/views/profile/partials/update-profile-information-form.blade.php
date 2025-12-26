<section class="profile-section">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-bottom">
            <h2 class="h4 mb-0">
                <i class="fas fa-user me-2 text-primary"></i>
                {{ __('Profile Information') }}
            </h2>
        </div>
        <div class="card-body">
            <form method="post" action="{{ route('admin.profile.update') }}">
                @csrf
                @method('patch')
                
                <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                    @csrf
                </form>

                <div class="row g-3">
                   
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Name') }}</label>
                        <div class="input-group">
                            <input type="text" name="name" 
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                  
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Email') }}</label>
                        <div class="input-group">
                            <input type="email" name="email" 
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="alert alert-light border mt-2 p-2">
                                <small class="d-block text-warning mb-1">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    {{ __('Email not verified') }}
                                </small>
                                <button form="send-verification" class="btn btn-link btn-sm p-0">
                                    {{ __('Click here to resend verification') }}
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

                @if (session('status') === 'verification-link-sent')
                    <div class="alert alert-success mt-3">
                        <i class="fas fa-check me-1"></i>
                        {{ __('Verification link sent!') }}
                    </div>
                @endif

                <div class="mt-4 pt-3 border-top">
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-1"></i>
                            {{ __('Update Profile') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>