@extends('layouts.app')

@section('title', 'All Cars - Car Marketplace')

@section('content')
<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-section set-bg" data-setbg="{{ asset('img/breadcrumb-bg.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>All Cars</h2>
                    <div class="breadcrumb__option">
                        <a href="{{ url('/') }}">Home</a>
                        <span>All Cars</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Cars Section Begin -->
<section class="cars spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>All Available Cars</h2>
                    <p>Showing {{ $cars->total() }} cars available in our marketplace</p>
                </div>
            </div>
        </div>
        
        <!-- Filters Section -->
        <div class="row mb-4">
            <div class="col-lg-12">
                <div class="car-filters">
                    <form method="GET" action="{{ route('cars.index') }}" class="filter-form">
                        <div class="row">
                            <div class="col-lg-3 col-md-6 mb-3">
                                <select name="car_type" class="form-control">
                                    <option value="">All Car Types</option>
                                    @foreach($carTypes as $carType)
                                        <option value="{{ $carType->id }}" {{ request('car_type') == $carType->id ? 'selected' : '' }}>
                                            {{ $carType->type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <input type="text" name="brand" class="form-control" placeholder="Brand" value="{{ request('brand') }}">
                            </div>
                            <div class="col-lg-2 col-md-6 mb-3">
                                <input type="number" name="min_price" class="form-control" placeholder="Min Price" value="{{ request('min_price') }}">
                            </div>
                            <div class="col-lg-2 col-md-6 mb-3">
                                <input type="number" name="max_price" class="form-control" placeholder="Max Price" value="{{ request('max_price') }}">
                            </div>
                            <div class="col-lg-2 col-md-12 mb-3">
                                <button type="submit" class="btn btn-primary w-100">Filter</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        @if($cars->count() > 0)
        <div class="row">
            @foreach($cars as $car)
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="car-item">
                    <div class="car-item__pic">
                        @if($car->images->count() > 0)
                            <img src="{{ asset('storage/' . $car->images->first()->image_path) }}" alt="{{ $car->brand }} {{ $car->model }}">
                        @else
                            <img src="{{ asset('img/cars/car-placeholder.jpg') }}" alt="{{ $car->brand }} {{ $car->model }}" onerror="this.src='{{ asset('img/car-types/suv.jpg') }}'">
                        @endif
                        <div class="car-item__pic__hover">
                            <a href="{{ route('cars.show', $car->id) }}" class="site-btn">View Details</a>
                        </div>
                        @if($car->is_featured)
                        <div class="car-item__featured">
                            <span>Featured</span>
                        </div>
                        @endif
                        @if($car->is_urgent)
                        <div class="car-item__urgent">
                            <span>Urgent</span>
                        </div>
                        @endif
                    </div>
                    <div class="car-item__text">
                        <div class="car-item__text__top">
                            <h5><a href="{{ route('cars.show', $car->id) }}">{{ $car->brand }} {{ $car->model }}</a></h5>
                            <div class="car-item__text__top__right">
                                <span class="car-item__price">₹{{ number_format($car->price) }}</span>
                            </div>
                        </div>
                        <div class="car-item__text__bottom">
                            <div class="car-item__text__bottom__left">
                                <span><i class="fa fa-calendar"></i> {{ $car->year }}</span>
                                <span><i class="fa fa-tachometer"></i> {{ number_format($car->mileage) }} km</span>
                            </div>
                            <div class="car-item__text__bottom__right">
                                <span><i class="fa fa-map-marker"></i> {{ $car->location }}</span>
                            </div>
                        </div>
                        <div class="car-item__text__details">
                            @if($car->carType)
                                <span class="car-item__type">{{ $car->carType->type }}</span>
                            @endif
                            <span class="car-item__fuel">{{ ucfirst($car->fuel_type) }}</span>
                            <span class="car-item__transmission">{{ ucfirst($car->transmission_type) }}</span>
                            <span class="car-item__condition">{{ ucfirst($car->condition) }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="row">
            <div class="col-lg-12">
                <div class="pagination">
                    {{ $cars->links() }}
                </div>
            </div>
        </div>
        @else
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="no-cars">
                    <i class="fa fa-car" style="font-size: 64px; color: #ddd; margin-bottom: 20px;"></i>
                    <h3>No Cars Available</h3>
                    <p>We don't have any cars available at the moment. Please check back later or try different filters.</p>
                    <a href="{{ route('car-types.index') }}" class="site-btn">Browse by Car Type</a>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
<!-- Cars Section End -->

<style>
.car-filters {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
}

.filter-form .form-control {
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 10px 15px;
    font-size: 14px;
}

.filter-form .form-control:focus {
    border-color: #f39c12;
    box-shadow: 0 0 0 0.2rem rgba(243, 156, 18, 0.25);
}

.car-item {
    margin-bottom: 30px;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.car-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.car-item__pic {
    position: relative;
    height: 250px;
    overflow: hidden;
}

.car-item__pic img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.car-item:hover .car-item__pic img {
    transform: scale(1.1);
}

.car-item__pic__hover {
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

.car-item:hover .car-item__pic__hover {
    opacity: 1;
}

.car-item__featured,
.car-item__urgent {
    position: absolute;
    top: 10px;
    right: 10px;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
    color: #fff;
}

.car-item__featured {
    background: #f39c12;
}

.car-item__urgent {
    background: #e74c3c;
}

.car-item__text {
    padding: 20px;
}

.car-item__text__top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
}

.car-item__text__top h5 {
    margin: 0;
    flex: 1;
}

.car-item__text__top h5 a {
    color: #333;
    text-decoration: none;
    font-weight: 600;
}

.car-item__text__top h5 a:hover {
    color: #f39c12;
}

.car-item__price {
    color: #f39c12;
    font-weight: 700;
    font-size: 18px;
}

.car-item__text__bottom {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
}

.car-item__text__bottom span {
    color: #666;
    font-size: 14px;
    margin-right: 15px;
}

.car-item__text__bottom span i {
    margin-right: 5px;
    color: #f39c12;
}

.car-item__text__details {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.car-item__type,
.car-item__fuel,
.car-item__transmission,
.car-item__condition {
    background: #f8f9fa;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    color: #666;
}

.car-item__type {
    background: #e3f2fd;
    color: #1976d2;
}

.no-cars {
    padding: 60px 20px;
}

.no-cars h3 {
    color: #333;
    margin-bottom: 15px;
}

.no-cars p {
    color: #666;
    margin-bottom: 30px;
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

.pagination {
    margin-top: 40px;
    text-align: center;
}

.pagination .pagination {
    display: inline-flex;
    gap: 5px;
}

.pagination .page-link {
    padding: 8px 12px;
    border: 1px solid #ddd;
    color: #333;
    text-decoration: none;
    border-radius: 4px;
}

.pagination .page-link:hover {
    background: #f39c12;
    color: #fff;
    border-color: #f39c12;
}

.pagination .page-item.active .page-link {
    background: #f39c12;
    border-color: #f39c12;
    color: #fff;
}
</style>
@endsection
