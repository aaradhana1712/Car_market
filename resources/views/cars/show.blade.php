@extends('layouts.app')

@section('title', $car->brand . ' ' . $car->model . ' - Car Marketplace')

@section('content')
<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-section set-bg" data-setbg="{{ asset('img/breadcrumb-bg.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>{{ $car->brand }} {{ $car->model }}</h2>
                    <div class="breadcrumb__option">
                        <a href="{{ url('/') }}">Home</a>
                        <a href="{{ route('cars.index') }}">All Cars</a>
                        <span>{{ $car->brand }} {{ $car->model }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Car Details Section Begin -->
<section class="car-details spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="car-details__content">
                    <!-- Car Images -->
                    <div class="car-details__images">
                        @if($car->images->count() > 0)
                            <div class="main-image">
                                <img src="{{ asset('storage/' . $car->images->first()->image_path) }}" alt="{{ $car->brand }} {{ $car->model }}" class="img-fluid">
                            </div>
                            @if($car->images->count() > 1)
                                <div class="thumbnail-images">
                                    @foreach($car->images as $image)
                                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $car->brand }} {{ $car->model }}" class="thumbnail">
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <div class="main-image">
                                <img src="{{ asset('img/cars/car-placeholder.jpg') }}" alt="{{ $car->brand }} {{ $car->model }}" class="img-fluid" onerror="this.src='{{ asset('img/car-types/suv.jpg') }}'">
                            </div>
                        @endif
                    </div>
                    
                    <!-- Car Description -->
                    <div class="car-details__description">
                        <h3>Description</h3>
                        <p>{{ $car->description }}</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="car-details__sidebar">
                    <!-- Car Info -->
                    <div class="car-info">
                        <h3>{{ $car->brand }} {{ $car->model }}</h3>
                        <div class="car-price">₹{{ number_format($car->price) }}</div>
                        
                        <div class="car-specs">
                            <div class="spec-item">
                                <span class="spec-label">Year:</span>
                                <span class="spec-value">{{ $car->year }}</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Mileage:</span>
                                <span class="spec-value">{{ number_format($car->mileage) }} km</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Fuel Type:</span>
                                <span class="spec-value">{{ ucfirst($car->fuel_type) }}</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Transmission:</span>
                                <span class="spec-value">{{ ucfirst($car->transmission_type) }}</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Condition:</span>
                                <span class="spec-value">{{ ucfirst($car->condition) }}</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Location:</span>
                                <span class="spec-value">{{ $car->location }}</span>
                            </div>
                            @if($car->carType)
                            <div class="spec-item">
                                <span class="spec-label">Car Type:</span>
                                <span class="spec-value">{{ $car->carType->type }}</span>
                            </div>
                            @endif
                        </div>
                        
                        @if($car->is_featured || $car->is_urgent)
                        <div class="car-badges">
                            @if($car->is_featured)
                                <span class="badge badge-featured">Featured</span>
                            @endif
                            @if($car->is_urgent)
                                <span class="badge badge-urgent">Urgent</span>
                            @endif
                        </div>
                        @endif
                    </div>
                    
                    <!-- Seller Info -->
                    <div class="seller-info">
                        <h4>Seller Information</h4>
                        <div class="seller-details">
                            <p><strong>Name:</strong> {{ $car->user->name }}</p>
                            <p><strong>Type:</strong> {{ ucfirst($car->user->user_type ?? 'Individual') }}</p>
                            @if($car->user->phone)
                                <p><strong>Phone:</strong> {{ $car->user->phone }}</p>
                            @endif
                        </div>
                        <a href="#" class="contact-seller-btn">Contact Seller</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Car Details Section End -->

<style>
.car-details__images {
    margin-bottom: 30px;
}

.main-image {
    margin-bottom: 15px;
    border-radius: 10px;
    overflow: hidden;
}

.main-image img {
    width: 100%;
    height: 400px;
    object-fit: cover;
}

.thumbnail-images {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.thumbnail {
    width: 80px;
    height: 60px;
    object-fit: cover;
    border-radius: 5px;
    cursor: pointer;
    transition: opacity 0.3s ease;
}

.thumbnail:hover {
    opacity: 0.7;
}

.car-details__description {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
}

.car-details__description h3 {
    color: #333;
    margin-bottom: 15px;
}

.car-details__sidebar {
    position: sticky;
    top: 20px;
}

.car-info {
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.car-info h3 {
    color: #333;
    margin-bottom: 10px;
}

.car-price {
    font-size: 24px;
    font-weight: 700;
    color: #f39c12;
    margin-bottom: 20px;
}

.car-specs {
    margin-bottom: 20px;
}

.spec-item {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #eee;
}

.spec-item:last-child {
    border-bottom: none;
}

.spec-label {
    font-weight: 600;
    color: #666;
}

.spec-value {
    color: #333;
}

.car-badges {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

.badge {
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
    color: #fff;
}

.badge-featured {
    background: #f39c12;
}

.badge-urgent {
    background: #e74c3c;
}

.seller-info {
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.seller-info h4 {
    color: #333;
    margin-bottom: 15px;
}

.seller-details p {
    margin-bottom: 8px;
    color: #666;
}

.contact-seller-btn {
    display: block;
    background: #f39c12;
    color: #fff;
    padding: 12px 20px;
    text-align: center;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    margin-top: 15px;
    transition: all 0.3s ease;
}

.contact-seller-btn:hover {
    background: #e67e22;
    color: #fff;
    transform: translateY(-2px);
}
</style>
@endsection
