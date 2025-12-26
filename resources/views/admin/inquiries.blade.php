@extends('admin.dashboard')

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Property Inquiries</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($inquiries->isEmpty())
        <div class="alert alert-info text-center shadow-sm">
            <i class="bi bi-info-circle me-1"></i> No inquiries found.
        </div>
    @else
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-hover align-middle mb-0 bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>Property</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Message</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($inquiries as $inq)
                    <tr>
                        <td>
                            <strong>{{ $inq->property->title ?? 'N/A' }}</strong>
                        </td>
                        <td>{{ $inq->name }}</td>
                        <td>
                            <a href="mailto:{{ $inq->email }}" class="text-decoration-none">
                                {{ $inq->email }}
                            </a>
                        </td>
                        <td>
                            <a href="tel:{{ $inq->phone }}" class="text-decoration-none">
                                {{ $inq->phone }}
                            </a>
                        </td>
                        <td class="text-truncate" style="max-width: 250px;" title="{{ $inq->message }}">
                            {{ Str::limit($inq->message, 50) }}
                        </td>
                        <td class="text-center">
                            <form method="POST" action="{{ route('admin.inquiries.destroy',$inq->id) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" 
                                        onclick="return confirm('Are you sure you want to delete this inquiry?');" 
                                        title="Delete Inquiry">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

       
    @endif

</div>
@endsection
