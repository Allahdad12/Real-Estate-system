@extends('layouts.admin')

@section('content')
<h1 class="h2 mb-4">Admin Dashboard</h1>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Total Properties</h5>
                <p class="fs-3">{{ $totalProperties ?? 0 }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Total Inquiries</h5>
                <p class="fs-3">{{ $totalInquiries ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
