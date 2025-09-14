<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Responsive Admin & Dashboard Template based on Bootstrap 5">
    <meta name="author" content="AdminKit">
    <meta name="keywords" content="adminkit, bootstrap, bootstrap 5, admin, dashboard, template, responsive, css, sass, html, theme, front-end, ui kit, web">

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="shortcut icon" href="{{ asset('img/icons/icon-48x48.png') }}" />

    <link rel="canonical" href="https://demo-basic.adminkit.io/" />

    <title>@yield('title', 'AdminKit Demo - Bootstrap 5 Admin Template')</title>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    @yield('styles')
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        @include('layouts.partials.sidebar')

        <!-- Main Content Area -->
        <div class="main">
            <!-- Navbar -->
            <nav class="navbar navbar-expand navbar-light navbar-bg">
                <a class="sidebar-toggle js-sidebar-toggle">
                    <i class="hamburger align-self-center"></i>
                </a>

                <div class="navbar-collapse collapse">
                    <ul class="navbar-nav navbar-align">
                        <li class="nav-item dropdown">
                            <a class="nav-icon dropdown-toggle" href="#" id="alertsDropdown" data-bs-toggle="dropdown">
                                <div class="position-relative">
                                    <i class="align-middle" data-feather="bell"></i>
                                    <span class="indicator">4</span>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0" aria-labelledby="alertsDropdown">
                                <div class="dropdown-menu-header">4 New Notifications</div>
                                <div class="list-group">
                                    <a href="#" class="list-group-item">
                                        <div class="row g-0 align-items-center">
                                            <div class="col-2"><i class="text-danger" data-feather="alert-circle"></i></div>
                                            <div class="col-10">
                                                <div class="text-dark">Update completed</div>
                                                <div class="text-muted small mt-1">Restart server 12 to complete the update.</div>
                                                <div class="text-muted small mt-1">30m ago</div>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#" class="list-group-item">
                                        <div class="row g-0 align-items-center">
                                            <div class="col-2"><i class="text-warning" data-feather="bell"></i></div>
                                            <div class="col-10">
                                                <div class="text-dark">Lorem ipsum</div>
                                                <div class="text-muted small mt-1">Aliquam ex eros, imperdiet vulputate hendrerit et.</div>
                                                <div class="text-muted small mt-1">2h ago</div>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#" class="list-group-item">
                                        <div class="row g-0 align-items-center">
                                            <div class="col-2"><i class="text-primary" data-feather="home"></i></div>
                                            <div class="col-10">
                                                <div class="text-dark">Login from 192.186.1.8</div>
                                                <div class="text-muted small mt-1">5h ago</div>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#" class="list-group-item">
                                        <div class="row g-0 align-items-center">
                                            <div class="col-2"><i class="text-success" data-feather="user-plus"></i></div>
                                            <div class="col-10">
                                                <div class="text-dark">New connection</div>
                                                <div class="text-muted small mt-1">Christina accepted your request.</div>
                                                <div class="text-muted small mt-1">14h ago</div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="dropdown-menu-footer">
                                    <a href="#" class="text-muted">Show all notifications</a>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-icon dropdown-toggle" href="#" id="messagesDropdown" data-bs-toggle="dropdown">
                                <div class="position-relative">
                                    <i class="align-middle" data-feather="message-square"></i>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end py-0" aria-labelledby="messagesDropdown">
                                <div class="dropdown-menu-header">
                                    <div class="position-relative">4 New Messages</div>
                                </div>
                                <div class="list-group">
                                    <a href="#" class="list-group-item">
                                        <div class="row g-0 align-items-center">
                                            <div class="col-2"><img src="{{ asset('img/avatars/avatar-5.jpg') }}" class="avatar img-fluid rounded-circle" alt="Vanessa Tucker"></div>
                                            <div class="col-10 ps-2">
                                                <div class="text-dark">Vanessa Tucker</div>
                                                <div class="text-muted small mt-1">Nam pretium turpis et arcu. Duis arcu tortor.</div>
                                                <div class="text-muted small mt-1">15m ago</div>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#" class="list-group-item">
                                        <div class="row g-0 align-items-center">
                                            <div class="col-2"><img src="{{ asset('img/avatars/avatar-2.jpg') }}" class="avatar img-fluid rounded-circle" alt="William Harris"></div>
                                            <div class="col-10 ps-2">
                                                <div class="text-dark">William Harris</div>
                                                <div class="text-muted small mt-1">Curabitur ligula sapien euismod vitae.</div>
                                                <div class="text-muted small mt-1">2h ago</div>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#" class="list-group-item">
                                        <div class="row g-0 align-items-center">
                                            <div class="col-2"><img src="{{ asset('img/avatars/avatar-4.jpg') }}" class="avatar img-fluid rounded-circle" alt="Christina Mason"></div>
                                            <div class="col-10 ps-2">
                                                <div class="text-dark">Christina Mason</div>
                                                <div class="text-muted small mt-1">Pellentesque auctor neque nec urna.</div>
                                                <div class="text-muted small mt-1">4h ago</div>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#" class="list-group-item">
                                        <div class="row g-0 align-items-center">
                                            <div class="col-2"><img src="{{ asset('img/avatars/avatar-3.jpg') }}" class="avatar img-fluid rounded-circle" alt="Sharon Lessman"></div>
                                            <div class="col-10 ps-2">
                                                <div class="text-dark">Sharon Lessman</div>
                                                <div class="text-muted small mt-1">Aenean tellus metus, bibendum sed, posuere ac, mattis non.</div>
                                                <div class="text-muted small mt-1">5h ago</div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="dropdown-menu-footer">
                                    <a href="#" class="text-muted">Show all messages</a>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown" data-bs-target="#userDropdownMenu">
                                <i class="align-middle" data-feather="settings"></i>
                            </a>
                            <div class="d-flex align-items-center">
                                <a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown" data-bs-target="#userDropdownMenu" id="userDropdown" role="button" aria-expanded="false">
                                    <img src="{{ asset('img/avatars/avatar.jpg') }}" class="avatar img-fluid rounded me-1" alt="User" /> 
                                    <span class="text-dark">{{ Auth::check() ? Auth::user()->name : 'Charles Hall' }}</span>
                                </a>
                                <button class="btn btn-sm btn-outline-secondary ms-2" onclick="switchUser()" title="Switch User">
                                    <i class="align-middle" data-feather="refresh-cw" style="width: 14px; height: 14px;"></i>
                                </button>
                            </div>
                            <div class="dropdown-menu dropdown-menu-end" id="userDropdownMenu" aria-labelledby="userDropdown">
                                <div class="dropdown-header">
                                    <div class="text-muted small">Logged in as</div>
                                    <div class="fw-bold">{{ Auth::check() ? Auth::user()->name : 'Charles Hall' }}</div>
                                </div>
                                <a class="dropdown-item" href="#" onclick="switchUser(); return false;"><i class="align-middle me-1" data-feather="refresh-cw"></i> Switch User</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('profile') }}"><i class="align-middle me-1" data-feather="user"></i> Profile</a>
                                <a class="dropdown-item" href="{{ route('dashboard') }}"><i class="align-middle me-1" data-feather="sliders"></i> Dashboard</a>
                                <a class="dropdown-item" href="{{ route('admin.cars.index') }}"><i class="align-middle me-1" data-feather="truck"></i> Manage Cars</a>
                                <a class="dropdown-item" href="{{ route('admin.car-types.index') }}"><i class="align-middle me-1" data-feather="grid"></i> Car Types</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('home') }}"><i class="align-middle me-1" data-feather="home"></i> View Website</a>
                                <a class="dropdown-item" href="{{ route('cars.all') }}"><i class="align-middle me-1" data-feather="search"></i> Browse Cars</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#"><i class="align-middle me-1" data-feather="settings"></i> Settings</a>
                                <a class="dropdown-item" href="#"><i class="align-middle me-1" data-feather="help-circle"></i> Help Center</a>
                                <div class="dropdown-divider"></div>
                                @if(Auth::check())
                                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                        @csrf
                                        <a class="dropdown-item text-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();"><i class="align-middle me-1" data-feather="log-out"></i> Log out</a>
                                    </form>
                                @else
                                    <a class="dropdown-item" href="{{ route('login') }}"><i class="align-middle me-1" data-feather="log-in"></i> Login</a>
                                    <a class="dropdown-item" href="{{ route('register') }}"><i class="align-middle me-1" data-feather="user-plus"></i> Register</a>
                                @endif
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Content -->
            <main class="content">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row text-muted">
                        <div class="col-6 text-start">
                            <p class="mb-0">
                                <a class="text-muted" href="https://adminkit.io/" target="_blank"><strong>AdminKit</strong></a> - <a class="text-muted" href="https://adminkit.io/" target="_blank"><strong>Bootstrap Admin Template</strong></a> &copy;
                            </p>
                        </div>
                        <div class="col-6 text-end">
                            <ul class="list-inline">
                                <li class="list-inline-item"><a class="text-muted" href="https://adminkit.io/" target="_blank">Support</a></li>
                                <li class="list-inline-item"><a class="text-muted" href="https://adminkit.io/" target="_blank">Help Center</a></li>
                                <li class="list-inline-item"><a class="text-muted" href="https://adminkit.io/" target="_blank">Privacy</a></li>
                                <li class="list-inline-item"><a class="text-muted" href="https://adminkit.io/" target="_blank">Terms</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Common Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.28.0/feather.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jsvectormap/1.5.3/jsvectormap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jsvectormap/1.5.3/maps/world.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        feather.replace();
        
        // Debug dropdown functionality
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Admin layout loaded');
            
            // Check if Bootstrap dropdown is available
            if (typeof bootstrap !== 'undefined') {
                console.log('Bootstrap 5 loaded successfully');
            } else {
                console.error('Bootstrap 5 not loaded');
            }
            
            // Initialize dropdown manually if needed
            const dropdownElement = document.querySelector('#userDropdown');
            const userDropdownMenu = document.querySelector('#userDropdownMenu');
            
            if (dropdownElement && userDropdownMenu) {
                console.log('User dropdown element found');
                
                // Add click event listener
                dropdownElement.addEventListener('click', function(e) {
                    console.log('User dropdown toggle clicked');
                    e.preventDefault();
                    
                    // Toggle dropdown manually
                    userDropdownMenu.classList.toggle('show');
                    console.log('User dropdown toggled');
                });
                
                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!dropdownElement.contains(e.target) && !userDropdownMenu.contains(e.target)) {
                        userDropdownMenu.classList.remove('show');
                    }
                });
            } else {
                console.error('User dropdown element not found');
            }
        });
        
        // User switching functionality
        let currentUser = 'Charles Hall';
        const users = ['Charles Hall', 'Abhimanyu yadav'];
        
        function switchUser() {
            const currentIndex = users.indexOf(currentUser);
            const nextIndex = (currentIndex + 1) % users.length;
            currentUser = users[nextIndex];
            
            // Update the display
            const nameSpan = document.querySelector('.nav-link .text-dark');
            const dropdownName = document.querySelector('.dropdown-header .fw-bold');
            
            if (nameSpan) {
                nameSpan.textContent = currentUser;
            }
            if (dropdownName) {
                dropdownName.textContent = currentUser;
            }
            
            // Show a brief notification
            const button = event.target.closest('button');
            if (button) {
                const originalIcon = button.innerHTML;
                button.innerHTML = '<i class="align-middle" data-feather="check" style="width: 14px; height: 14px;"></i>';
                feather.replace();
                
                setTimeout(() => {
                    button.innerHTML = originalIcon;
                    feather.replace();
                }, 1000);
            }
        }
    </script>
    @yield('scripts')
</body>
</html>