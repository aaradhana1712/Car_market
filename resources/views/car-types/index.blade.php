@extends('layouts.app')

@section('title', 'Car Types - Car Marketplace')

@section('content')
<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-section set-bg" data-setbg="{{ asset('img/breadcrumb-bg.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>Car Types</h2>
                    <div class="breadcrumb__option">
                        <a href="{{ url('/') }}">Home</a>
                        <span>Car Types</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Car Types Section Begin -->
<section class="car-types spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>Browse by Car Type</h2>
                    <p>Choose from our wide variety of car types to find your perfect vehicle</p>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- All Cars Card -->
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="car-type-item">
                    <div class="car-type-item__pic">
                        <img src="{{ asset('img/car-types/all-cars.jpg') }}" alt="All Cars" onerror="this.src='{{ asset('img/car-types/suv.jpg') }}'">
                        <div class="car-type-item__pic__hover">
                            <a href="{{ route('cars.all') }}" class="site-btn">View All Cars</a>
                        </div>
                    </div>
                    <div class="car-type-item__text">
                        <h5><a href="{{ route('cars.all') }}">All Cars</a></h5>
                        <p>Browse through all available cars in our marketplace</p>
                        <div class="car-type-item__count">
                            <span>{{ \App\Models\Car::approved()->count() }} Cars Available</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Car Type Cards -->
            @foreach($carTypes as $carType)
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="car-type-item">
                    <div class="car-type-item__pic">
                        <img src="{{ asset($carType->image) }}" alt="{{ $carType->type }}" onerror="this.src='{{ asset('img/car-types/suv.jpg') }}'">
                        <div class="car-type-item__pic__hover">
                            <a href="{{ route('car-types.show', $carType->id) }}" class="site-btn">View {{ $carType->type }}s</a>
                        </div>
                    </div>
                    <div class="car-type-item__text">
                        <h5><a href="{{ route('car-types.show', $carType->id) }}">{{ $carType->type }}</a></h5>
                        <p>Explore our collection of {{ strtolower($carType->type) }}s</p>
                        <div class="car-type-item__count">
                            <span>{{ $carType->cars_count }} {{ $carType->type }}{{ $carType->cars_count != 1 ? 's' : '' }} Available</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<!-- Car Types Section End -->

<style>
.car-type-item {
    margin-bottom: 30px;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.car-type-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.car-type-item__pic {
    position: relative;
    height: 250px;
    overflow: hidden;
}

.car-type-item__pic img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.car-type-item:hover .car-type-item__pic img {
    transform: scale(1.1);
}

.car-type-item__pic__hover {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.car-type-item:hover .car-type-item__pic__hover {
    opacity: 1;
}

.car-type-item__text {
    padding: 20px;
}

.car-type-item__text h5 {
    margin-bottom: 10px;
}

.car-type-item__text h5 a {
    color: #333;
    text-decoration: none;
    font-weight: 600;
}

.car-type-item__text h5 a:hover {
    color: #f39c12;
}

.car-type-item__text p {
    color: #666;
    margin-bottom: 15px;
    font-size: 14px;
}

.car-type-item__count {
    background: #f8f9fa;
    padding: 8px 12px;
    border-radius: 20px;
    display: inline-block;
}

.car-type-item__count span {
    color: #f39c12;
    font-weight: 600;
    font-size: 12px;
}

.site-btn {
    background: #f39c12;
    color: #fff;
    padding: 10px 20px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.site-btn:hover {
    background: #e67e22;
    color: #fff;
    transform: translateY(-2px);
}
</style>
@endsection
