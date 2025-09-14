@extends('layouts.admin')

@section('title', 'Add New Car Type')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-2 mb-xl-3">
        <div class="col-auto d-none d-sm-block">
            <h3><strong>Add New Car Type</strong></h3>
        </div>
        <div class="col-auto ms-auto text-end mt-n1">
            <a href="{{ route('admin.car-types.index') }}" class="btn btn-outline-secondary">
                <i class="align-middle" data-feather="arrow-left"></i> Back to Car Types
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

                    <form method="POST" action="{{ route('admin.car-types.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="type" class="form-label">Car Type Name *</label>
                                    <input type="text" class="form-control" id="type" name="type" 
                                           value="{{ old('type') }}" placeholder="e.g., Sedan, SUV, Hatchback" required>
                                    <div class="form-text">This will be displayed to users on the website.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="key" class="form-label">Unique Key *</label>
                                    <input type="text" class="form-control" id="key" name="key" 
                                           value="{{ old('key') }}" placeholder="e.g., sedan, suv, hatchback" required>
                                    <div class="form-text">Used in URLs and for filtering. Use lowercase letters and hyphens only.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="image" class="form-label">Car Type Image</label>
                                    <input type="file" class="form-control" id="image" name="image" 
                                           accept="image/*">
                                    <div class="form-text">Recommended size: 400x300px. Maximum file size: 2MB.</div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">Preview</h6>
                                        <div id="image-preview" class="text-center mb-3">
                                            <div class="bg-light d-flex align-items-center justify-content-center rounded" 
                                                 style="height: 120px;">
                                                <i class="align-middle" data-feather="image" style="width: 48px; height: 48px;"></i>
                                            </div>
                                        </div>
                                        <div id="preview-text">
                                            <strong id="preview-type">Car Type Name</strong>
                                            <br>
                                            <small class="text-muted" id="preview-key">unique-key</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <hr>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.car-types.index') }}" class="btn btn-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Add Car Type</button>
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
    // Live preview functionality
    document.getElementById('type').addEventListener('input', function() {
        document.getElementById('preview-type').textContent = this.value || 'Car Type Name';
    });

    document.getElementById('key').addEventListener('input', function() {
        // Convert to lowercase and replace spaces with hyphens
        const key = this.value.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
        this.value = key;
        document.getElementById('preview-key').textContent = key || 'unique-key';
    });

    // Image preview
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('image-preview');
                preview.innerHTML = `<img src="${e.target.result}" class="img-fluid rounded" style="max-height: 120px; object-fit: cover;">`;
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
