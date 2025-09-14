@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('styles')
    {{-- Extra CSS if needed --}}
@endsection

@section('content')
    <div class="container-fluid p-0">
        <h1 class="h3 mb-3"><strong>Car Marketplace</strong> Dashboard</h1>

        <div class="row">
            <div class="col-xl-6 col-xxl-5 d-flex">
                <div class="w-100">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col mt-0">
                                            <h5 class="card-title">Total Cars</h5>
                                        </div>
                                        <div class="col-auto">
                                            <div class="stat text-primary">
                                                <i class="align-middle" data-feather="truck"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <h1 class="mt-1 mb-3">{{ \App\Models\Car::count() }}</h1>
                                    <div class="mb-0">
                                        <span class="text-success"> <i class="mdi mdi-arrow-top-right"></i> {{ \App\Models\Car::where('created_at', '>=', now()->subWeek())->count() }} </span>
                                        <span class="text-muted">This week</span>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col mt-0">
                                            <h5 class="card-title">Car Types</h5>
                                        </div>
                                        <div class="col-auto">
                                            <div class="stat text-primary">
                                                <i class="align-middle" data-feather="grid"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <h1 class="mt-1 mb-3">{{ \App\Models\CarType::count() }}</h1>
                                    <div class="mb-0">
                                        <span class="text-info"> <i class="mdi mdi-arrow-right"></i> </span>
                                        <span class="text-muted">Available types</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col mt-0">
                                            <h5 class="card-title">Pending Cars</h5>
                                        </div>
                                        <div class="col-auto">
                                            <div class="stat text-warning">
                                                <i class="align-middle" data-feather="clock"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <h1 class="mt-1 mb-3">{{ \App\Models\Car::where('status', 'pending')->count() }}</h1>
                                    <div class="mb-0">
                                        <span class="text-warning"> <i class="mdi mdi-arrow-right"></i> </span>
                                        <span class="text-muted">Awaiting approval</span>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col mt-0">
                                            <h5 class="card-title">Approved Cars</h5>
                                        </div>
                                        <div class="col-auto">
                                            <div class="stat text-success">
                                                <i class="align-middle" data-feather="check-circle"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <h1 class="mt-1 mb-3">{{ \App\Models\Car::where('status', 'approved')->count() }}</h1>
                                    <div class="mb-0">
                                        <span class="text-success"> <i class="mdi mdi-arrow-right"></i> </span>
                                        <span class="text-muted">Live on website</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-xxl-7">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body py-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <a href="{{ route('admin.cars.create') }}" class="btn btn-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center py-4">
                                    <i class="align-middle mb-2" data-feather="plus-circle" style="width: 32px; height: 32px;"></i>
                                    <span>Add New Car</span>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('admin.car-types.create') }}" class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center py-4">
                                    <i class="align-middle mb-2" data-feather="grid" style="width: 32px; height: 32px;"></i>
                                    <span>Add Car Type</span>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary w-100 h-100 d-flex flex-column align-items-center justify-content-center py-4">
                                    <i class="align-middle mb-2" data-feather="truck" style="width: 32px; height: 32px;"></i>
                                    <span>Manage Cars</span>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('admin.car-types.index') }}" class="btn btn-outline-info w-100 h-100 d-flex flex-column align-items-center justify-content-center py-4">
                                    <i class="align-middle mb-2" data-feather="settings" style="width: 32px; height: 32px;"></i>
                                    <span>Manage Types</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-md-6 col-xxl-3 d-flex order-2 order-xxl-3">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Browser Usage</h5>
                    </div>
                    <div class="card-body d-flex">
                        <div class="align-self-center w-100">
                            <div class="py-3">
                                <div class="chart chart-xs">
                                    <canvas id="chartjs-dashboard-pie"></canvas>
                                </div>
                            </div>
                            <table class="table mb-0">
                                <tbody>
                                    <tr>
                                        <td>Chrome</td>
                                        <td class="text-end">4306</td>
                                    </tr>
                                    <tr>
                                        <td>Firefox</td>
                                        <td class="text-end">3801</td>
                                    </tr>
                                    <tr>
                                        <td>IE</td>
                                        <td class="text-end">1689</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-12 col-xxl-6 d-flex order-3 order-xxl-2">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Real-Time</h5>
                    </div>
                    <div class="card-body px-4">
                        <div id="world_map" style="height:350px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xxl-3 d-flex order-1 order-xxl-1">
                <div class="card flex-fill">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Calendar</h5>
                    </div>
                    <div class="card-body d-flex">
                        <div class="align-self-center w-100">
                            <div class="chart">
                                <div id="datetimepicker-dashboard"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-lg-8 col-xxl-9 d-flex">
                <div class="card flex-fill">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Recent Cars</h5>
                    </div>
                    <table class="table table-hover my-0">
                        <thead>
                            <tr>
                                <th>Car</th>
                                <th class="d-none d-xl-table-cell">Type</th>
                                <th class="d-none d-xl-table-cell">Price</th>
                                <th>Status</th>
                                <th class="d-none d-md-table-cell">Owner</th>
                                <th class="d-none d-md-table-cell">Added</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Car::with(['carType', 'user'])->latest()->take(8)->get() as $car)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($car->images->count() > 0)
                                                <img src="{{ asset('storage/' . $car->images->first()->image_path) }}" 
                                                     alt="{{ $car->brand }} {{ $car->model }}" 
                                                     class="img-thumbnail me-2" style="width: 40px; height: 30px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center me-2" 
                                                     style="width: 40px; height: 30px;">
                                                    <i class="align-middle" data-feather="image" style="width: 16px; height: 16px;"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <strong>{{ $car->brand }} {{ $car->model }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $car->year }} • {{ $car->mileage }} km</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="d-none d-xl-table-cell">
                                        <span class="badge bg-info">{{ $car->carType->type ?? 'N/A' }}</span>
                                    </td>
                                    <td class="d-none d-xl-table-cell">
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
                                    </td>
                                    <td class="d-none d-md-table-cell">{{ $car->user->name }}</td>
                                    <td class="d-none d-md-table-cell">{{ $car->created_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="align-middle" data-feather="truck" style="width: 32px; height: 32px;"></i>
                                            <br><br>
                                            No cars found.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-12 col-lg-4 col-xxl-3 d-flex">
                <div class="card flex-fill w-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Monthly Sales</h5>
                    </div>
                    <div class="card-body d-flex w-100">
                        <div class="align-self-center chart chart-lg">
                            <canvas id="chartjs-dashboard-bar"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Line Chart
            var ctx = document.getElementById("chartjs-dashboard-line").getContext("2d");
            var gradient = ctx.createLinearGradient(0, 0, 0, 225);
            gradient.addColorStop(0, "rgba(215, 227, 244, 1)");
            gradient.addColorStop(1, "rgba(215, 227, 244, 0)");
            new Chart(document.getElementById("chartjs-dashboard-line"), {
                type: "line",
                data: {
                    labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                    datasets: [{
                        label: "Sales ($)",
                        fill: true,
                        backgroundColor: gradient,
                        borderColor: window.theme ? window.theme.primary : '#007bff',
                        data: [2115, 1562, 1584, 1892, 1587, 1923, 2566, 2448, 2805, 3438, 2917, 3327]
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    legend: { display: false },
                    tooltips: { intersect: false },
                    hover: { intersect: true },
                    plugins: { filler: { propagate: false } },
                    scales: {
                        xAxes: [{ reverse: true, gridLines: { color: "rgba(0,0,0,0.0)" } }],
                        yAxes: [{ ticks: { stepSize: 1000 }, display: true, borderDash: [3, 3], gridLines: { color: "rgba(0,0,0,0.0)" } }]
                    }
                }
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Pie Chart
            new Chart(document.getElementById("chartjs-dashboard-pie"), {
                type: "pie",
                data: {
                    labels: ["Chrome", "Firefox", "IE"],
                    datasets: [{
                        data: [4306, 3801, 1689],
                        backgroundColor: [window.theme ? window.theme.primary : '#007bff', window.theme ? window.theme.warning : '#ffc107', window.theme ? window.theme.danger : '#dc3545'],
                        borderWidth: 5
                    }]
                },
                options: {
                    responsive: !window.MSInputMethodContext,
                    maintainAspectRatio: false,
                    legend: { display: false },
                    cutoutPercentage: 75
                }
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Bar Chart
            new Chart(document.getElementById("chartjs-dashboard-bar"), {
                type: "bar",
                data: {
                    labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                    datasets: [{
                        label: "This year",
                        backgroundColor: window.theme ? window.theme.primary : '#007bff',
                        borderColor: window.theme ? window.theme.primary : '#007bff',
                        hoverBackgroundColor: window.theme ? window.theme.primary : '#007bff',
                        hoverBorderColor: window.theme ? window.theme.primary : '#007bff',
                        data: [54, 67, 41, 55, 62, 45, 55, 73, 60, 76, 48, 79],
                        barPercentage: .75,
                        categoryPercentage: .5
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    legend: { display: false },
                    scales: {
                        yAxes: [{ gridLines: { display: false }, stacked: false, ticks: { stepSize: 20 } }],
                        xAxes: [{ stacked: false, gridLines: { color: "transparent" } }]
                    }
                }
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // World Map
            var markers = [
                { coords: [31.230391, 121.473701], name: "Shanghai" },
                { coords: [28.704060, 77.102493], name: "Delhi" },
                { coords: [6.524379, 3.379206], name: "Lagos" },
                { coords: [35.689487, 139.691711], name: "Tokyo" },
                { coords: [23.129110, 113.264381], name: "Guangzhou" },
                { coords: [40.7127837, -74.0059413], name: "New York" },
                { coords: [34.052235, -118.243683], name: "Los Angeles" },
                { coords: [41.878113, -87.629799], name: "Chicago" },
                { coords: [51.507351, -0.127758], name: "London" },
                { coords: [40.416775, -3.703790], name: "Madrid" }
            ];
            var map = new jsVectorMap({
                map: "world",
                selector: "#world_map",
                zoomButtons: true,
                markers: markers,
                markerStyle: {
                    initial: { r: 9, strokeWidth: 7, strokeOpacity: .4, fill: window.theme ? window.theme.primary : '#007bff' },
                    hover: { fill: window.theme ? window.theme.primary : '#007bff', stroke: window.theme ? window.theme.primary : '#007bff' }
                },
                zoomOnScroll: false
            });
            window.addEventListener("resize", () => { map.updateSize(); });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Calendar
            var date = new Date(Date.now() - 5 * 24 * 60 * 60 * 1000);
            var defaultDate = date.getUTCFullYear() + "-" + (date.getUTCMonth() + 1) + "-" + date.getUTCDate();
            document.getElementById("datetimepicker-dashboard").flatpickr({
                inline: true,
                prevArrow: "<span title=\"Previous month\">&laquo;</span>",
                nextArrow: "<span title=\"Next month\">&raquo;</span>",
                defaultDate: defaultDate
            });
        });
    </script>
@endsection