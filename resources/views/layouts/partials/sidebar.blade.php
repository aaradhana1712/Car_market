<!-- resources/views/layouts/partials/sidebar.blade.php -->
<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">
        <a class="sidebar-brand" href="{{ route('dashboard') }}">
            <span class="align-middle">AdminKit</span>
        </a>

        <ul class="sidebar-nav">
            <li class="sidebar-header">Pages</li>
            <li class="sidebar-item {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('dashboard') }}">
                    <i class="align-middle" data-feather="sliders"></i> <span class="align-middle">Dashboard</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('profile') }}">
                    <i class="align-middle" data-feather="user"></i> <span class="align-middle">Profile</span>
                </a>
            </li>

            <li class="sidebar-header">Car Management</li>
            <li class="sidebar-item {{ request()->routeIs('admin.cars.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('admin.cars.index') }}">
                    <i class="align-middle" data-feather="truck"></i> <span class="align-middle">Manage Cars</span>
                </a>
            </li>
            <li class="sidebar-item {{ request()->routeIs('admin.car-types.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('admin.car-types.index') }}">
                    <i class="align-middle" data-feather="grid"></i> <span class="align-middle">Car Types</span>
                </a>
            </li>

            <li class="sidebar-header">Public Pages</li>
            <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('home') }}">
                    <i class="align-middle" data-feather="home"></i> <span class="align-middle">View Website</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('cars.all') }}">
                    <i class="align-middle" data-feather="search"></i> <span class="align-middle">Browse Cars</span>
                </a>
            </li>

            <li class="sidebar-header">Tools & Components</li>
            <li class="sidebar-item">
                <a class="sidebar-link" href="#">
                    <i class="align-middle" data-feather="square"></i> <span class="align-middle">Buttons</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link" href="#">
                    <i class="align-middle" data-feather="check-square"></i> <span class="align-middle">Forms</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link" href="#">
                    <i class="align-middle" data-feather="grid"></i> <span class="align-middle">Cards</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link" href="#">
                    <i class="align-middle" data-feather="align-left"></i> <span class="align-middle">Typography</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link" href="#">
                    <i class="align-middle" data-feather="coffee"></i> <span class="align-middle">Icons</span>
                </a>
            </li>

            <li class="sidebar-header">Plugins & Addons</li>
            <li class="sidebar-item">
                <a class="sidebar-link" href="#">
                    <i class="align-middle" data-feather="bar-chart-2"></i> <span class="align-middle">Charts</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link" href="#">
                    <i class="align-middle" data-feather="map"></i> <span class="align-middle">Maps</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-cta">
            <div class="sidebar-cta-content">
                <strong class="d-inline-block mb-2">Upgrade to Pro</strong>
                <div class="mb-3 text-sm">Are you looking for more components? Check out our premium version.</div>
                <div class="d-grid">
                    <a href="https://adminkit.io/" class="btn btn-primary" target="_blank">Upgrade to Pro</a>
                </div>
            </div>
        </div>
    </div>
</nav>