@extends('layouts.admin')

@section('title', 'Manage Car Types')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3><strong>Manage Car Types</strong></h3>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="{{ route('admin.car-types.create') }}" class="btn btn-primary">
                <i class="align-middle" data-feather="plus"></i> Add New Car Type
            </a>
        </div>
    </div>

    <!-- Search -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.car-types.index') }}" class="row g-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="search" placeholder="Search car types..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <a href="{{ route('admin.car-types.index') }}" class="btn btn-outline-secondary">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Car Types Grid -->
    <div class="row">
        @forelse($carTypes as $carType)
            <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            @if($carType->image)
                                <img src="{{ asset('storage/' . $carType->image) }}" 
                                     alt="{{ $carType->type }}" 
                                     class="img-fluid rounded" 
                                     style="max-height: 120px; object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center rounded" 
                                     style="height: 120px;">
                                    <i class="align-middle" data-feather="grid" style="width: 48px; height: 48px;"></i>
                                </div>
                            @endif
                        </div>
                        
                        <h5 class="card-title text-center">{{ $carType->type }}</h5>
                        <p class="card-text text-center text-muted">
                            <small>Key: {{ $carType->key }}</small>
                        </p>
                        
                        <div class="text-center mb-3">
                            <span class="badge bg-info">
                                {{ $carType->cars_count }} {{ Str::plural('car', $carType->cars_count) }}
                            </span>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.car-types.show', $carType) }}" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="align-middle" data-feather="eye"></i> View Cars
                            </a>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.car-types.edit', $carType) }}" 
                                   class="btn btn-outline-secondary btn-sm">
                                    <i class="align-middle" data-feather="edit"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.car-types.destroy', $carType) }}" 
                                      class="d-inline" onsubmit="return confirm('Are you sure you want to delete this car type? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="align-middle" data-feather="trash-2"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <div class="text-muted">
                            <i class="align-middle" data-feather="grid" style="width: 64px; height: 64px;"></i>
                            <br><br>
                            <h4>No car types found</h4>
                            <p>Get started by adding your first car type.</p>
                            <a href="{{ route('admin.car-types.create') }}" class="btn btn-primary">
                                <i class="align-middle" data-feather="plus"></i> Add Car Type
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($carTypes->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $carTypes->appends(request()->query())->links() }}
        </div>
    @endif

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show position-fixed" 
             style="top: 20px; right: 20px; z-index: 9999;" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show position-fixed" 
             style="top: 20px; right: 20px; z-index: 9999;" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
</script>
@endsection
