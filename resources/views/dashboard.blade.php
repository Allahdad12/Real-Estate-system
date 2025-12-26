@extends('admin.dashboard')

@section('content')
<div class="d-flex align-items-center justify-content-center vh-100 bg-light">
    <div class="text-center">
       
        <div class="mb-4">
            <i class="bi bi-hourglass-split display-1 text-primary"></i>
        </div>

       
        <h1 class="display-4 fw-bold text-dark">Coming Soon</h1>
        <p class="lead text-muted mb-4">
            We're working hard to bring you an amazing user dashboard experience. Stay tuned!
        </p>

       
        <div class="progress mb-4" style="height: 20px; max-width: 400px; margin: auto;">
            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" 
                 role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
                75% Complete
            </div>
        </div>

    
       
    </div>
</div>
@endsection