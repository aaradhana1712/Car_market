@extends('layouts.admin')

@section('title', 'Manage Cars')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3><strong>Manage Cars</strong></h3>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="{{ route('admin.cars.create') }}" class="btn btn-primary">
                <i class="align-middle" data-feather="plus"></i> Add New Car
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.cars.index') }}" class="row g-3">
                <div class="col-md-3">
                    <input type="text" class="form-control" name="search" placeholder="Search cars..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select class="form-select" name="car_type_id">
                        <option value="">All Car Types</option>
                        @foreach($carTypes as $carType)
                            <option value="{{ $carType->id }}" {{ request('car_type_id') == $carType->id ? 'selected' : '' }}>
                                {{ $carType->type }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" name="status">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Cars Table -->
    <div class="card">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Car Details</th>
                            <th>Type</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Owner</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cars as $car)
                            <tr>
                                <td>
                                    @if($car->images->count() > 0)
                                        <img src="{{ asset('storage/' . $car->images->first()->image_path) }}" 
                                             alt="{{ $car->brand }} {{ $car->model }}" 
                                             class="img-thumbnail" style="width: 60px; height: 45px; object-fit: cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center" 
                                             style="width: 60px; height: 45px;">
                                            <i class="align-middle" data-feather="image" style="width: 20px; height: 20px;"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $car->brand }} {{ $car->model }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $car->year }} • {{ $car->mileage }} km</small>
                                        <br>
                                        <small class="text-muted">{{ $car->location }}</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $car->carType->type ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <strong>₹{{ number_format($car->price) }}</strong>
                                </td>
                                <td>
                                    @switch($car->status)
                                        @case('pending')
                                            <span class="badge bg-warning">Pending</span>
                                            @break
                                        @case('approved')
                                            <span class="badge bg-success">Approved</span>
                                            @break
                                        @case('rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ ucfirst($car->status) }}</span>
                                    @endswitch
                                    
                                    @if($car->is_featured)
                                        <br><small class="text-primary">⭐ Featured</small>
                                    @endif
                                    
                                    @if($car->is_urgent)
                                        <br><small class="text-danger">🔥 Urgent</small>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $car->user->name }}</small>
                                    <br>
                                    <small class="text-muted">{{ $car->user->seller_type }}</small>
                                </td>
                                <td>
                                    <small>{{ $car->created_at->format('M d, Y') }}</small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.cars.show', $car) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="align-middle" data-feather="eye"></i>
                                        </a>
                                        <a href="{{ route('admin.cars.edit', $car) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="align-middle" data-feather="edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.cars.destroy', $car) }}" 
                                              class="d-inline" onsubmit="return confirm('Are you sure you want to delete this car?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="align-middle" data-feather="trash-2"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="align-middle" data-feather="truck" style="width: 48px; height: 48px;"></i>
                                        <br><br>
                                        No cars found.
                                        <br>
                                        <a href="{{ route('admin.cars.create') }}" class="btn btn-primary mt-2">Add Your First Car</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($cars->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $cars->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Auto-submit form on filter change
    document.querySelectorAll('select[name="car_type_id"], select[name="status"]').forEach(select => {
        select.addEventListener('change', function() {
            this.form.submit();
        });
    });
</script>
@endsection
