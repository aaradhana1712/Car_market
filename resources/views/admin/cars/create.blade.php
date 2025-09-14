@extends('layouts.admin')

@section('title', 'Add New Car')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3><strong>Add New Car</strong></h3>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary">
                <i class="align-middle" data-feather="arrow-left"></i> Back to Cars
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.cars.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <!-- Basic Information -->
                            <div class="col-md-6">
                                <h5 class="mb-3">Basic Information</h5>
                                
                                <div class="mb-3">
                                    <label for="car_type_id" class="form-label">Car Type *</label>
                                    <select class="form-select" id="car_type_id" name="car_type_id" required>
                                        <option value="">Select Car Type</option>
                                        @foreach($carTypes as $carType)
                                            <option value="{{ $carType->id }}" {{ old('car_type_id') == $carType->id ? 'selected' : '' }}>
                                                {{ $carType->type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="category" class="form-label">Category *</label>
                                    <input type="text" class="form-control" id="category" name="category" 
                                           value="{{ old('category') }}" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="brand" class="form-label">Brand *</label>
                                            <input type="text" class="form-control" id="brand" name="brand" 
                                                   value="{{ old('brand') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="model" class="form-label">Model *</label>
                                            <input type="text" class="form-control" id="model" name="model" 
                                                   value="{{ old('model') }}" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="year" class="form-label">Year *</label>
                                            <input type="number" class="form-control" id="year" name="year" 
                                                   value="{{ old('year') }}" min="1990" max="{{ date('Y') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="mileage" class="form-label">Mileage (km) *</label>
                                            <input type="number" class="form-control" id="mileage" name="mileage" 
                                                   value="{{ old('mileage') }}" min="0" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="location" class="form-label">Location *</label>
                                    <input type="text" class="form-control" id="location" name="location" 
                                           value="{{ old('location') }}" required>
                                </div>
                            </div>

                            <!-- Technical Details -->
                            <div class="col-md-6">
                                <h5 class="mb-3">Technical Details</h5>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="fuel_type" class="form-label">Fuel Type *</label>
                                            <select class="form-select" id="fuel_type" name="fuel_type" required>
                                                <option value="">Select Fuel Type</option>
                                                <option value="petrol" {{ old('fuel_type') == 'petrol' ? 'selected' : '' }}>Petrol</option>
                                                <option value="diesel" {{ old('fuel_type') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                                <option value="cng" {{ old('fuel_type') == 'cng' ? 'selected' : '' }}>CNG</option>
                                                <option value="electric" {{ old('fuel_type') == 'electric' ? 'selected' : '' }}>Electric</option>
                                                <option value="hybrid" {{ old('fuel_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="transmission_type" class="form-label">Transmission *</label>
                                            <select class="form-select" id="transmission_type" name="transmission_type" required>
                                                <option value="">Select Transmission</option>
                                                <option value="manual" {{ old('transmission_type') == 'manual' ? 'selected' : '' }}>Manual</option>
                                                <option value="automatic" {{ old('transmission_type') == 'automatic' ? 'selected' : '' }}>Automatic</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="condition" class="form-label">Condition *</label>
                                            <select class="form-select" id="condition" name="condition" required>
                                                <option value="">Select Condition</option>
                                                <option value="new" {{ old('condition') == 'new' ? 'selected' : '' }}>New</option>
                                                <option value="used" {{ old('condition') == 'used' ? 'selected' : '' }}>Used</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="status" class="form-label">Status *</label>
                                            <select class="form-select" id="status" name="status" required>
                                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="price" class="form-label">Price (₹) *</label>
                                    <input type="number" class="form-control" id="price" name="price" 
                                           value="{{ old('price') }}" min="0" step="0.01" required>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1" 
                                               {{ old('is_featured') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_featured">Featured Car</label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="is_urgent" name="is_urgent" value="1" 
                                               {{ old('is_urgent') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_urgent">Urgent Sale</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="row">
                            <div class="col-12">
                                <h5 class="mb-3">Description</h5>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description *</label>
                                    <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Images -->
                        <div class="row">
                            <div class="col-12">
                                <h5 class="mb-3">Images</h5>
                                <div class="mb-3">
                                    <label for="images" class="form-label">Car Images</label>
                                    <input type="file" class="form-control" id="images" name="images[]" multiple 
                                           accept="image/*">
                                    <div class="form-text">You can select multiple images. Maximum file size: 2MB per image.</div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <hr>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.cars.index') }}" class="btn btn-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Add Car</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Auto-fill category based on car type selection
    document.getElementById('car_type_id').addEventListener('change', function() {
        const carTypeSelect = this;
        const categoryInput = document.getElementById('category');
        const selectedOption = carTypeSelect.options[carTypeSelect.selectedIndex];
        
        if (selectedOption.value) {
            categoryInput.value = selectedOption.text;
        } else {
            categoryInput.value = '';
        }
    });

    // Set current year as max for year input
    document.getElementById('year').setAttribute('max', new Date().getFullYear());
</script>
@endsection
