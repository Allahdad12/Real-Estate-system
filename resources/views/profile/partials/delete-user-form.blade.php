<section class="profile-section">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-bottom">
            <h2 class="h4 mb-0 text-danger">
                <i class="fas fa-user-slash me-2 text-danger"></i>
                {{ __('Delete Account') }}
            </h2>
            <p class="text-muted small mb-0">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
            </p>
        </div>

        <div class="card-body">
            <!-- Trigger button -->
            <button type="button" 
                    class="btn btn-danger px-4" 
                    data-bs-toggle="modal" 
                    data-bs-target="#confirmUserDeletion">
                <i class="fas fa-trash-alt me-1"></i>
                {{ __('Delete Account') }}
            </button>

            <!-- Modal -->
            <div class="modal fade" id="confirmUserDeletion" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                {{ __('Confirm Account Deletion') }}
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <form method="post" action="{{ route('admin.profile.destroy') }}">
                            @csrf
                            @method('delete')

                            <div class="modal-body">
                                <p class="mb-3">
                                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                                </p>

                                <div class="mb-3">
                                    <label for="password" class="form-label">{{ __('Password') }}</label>
                                    <input id="password" 
                                           name="password" 
                                           type="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           placeholder="{{ __('Password') }}">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-1"></i>
                                    {{ __('Cancel') }}
                                </button>
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash-alt me-1"></i>
                                    {{ __('Delete Account') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>