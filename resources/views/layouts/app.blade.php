<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Asset Management')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fc;
        }
        
        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            z-index: 100;
            box-shadow: 3px 0 10px rgba(0,0,0,0.1);
            padding-top: 70px;
        }
        
        /* NAVBAR */
        .navbar-custom {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 70px;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
            padding: 0 1rem;
        }
        
        .navbar-content {
            margin-left: 250px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100%;
        }
        
        .navbar-title {
            font-weight: 600;
            color: #374151;
        }
        
        .navbar-search {
            width: 400px;
        }
        
        .navbar-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            margin-top: 70px;
            min-height: calc(100vh - 70px);
            padding: 2rem;
        }
        
        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding-top: 70px;
            }
            
            .main-content {
                margin-left: 70px;
                padding: 1rem;
            }
            
            .sidebar .nav-text {
                display: none;
            }
            
            .navbar-content {
                margin-left: 70px;
            }
            
            .navbar-search {
                width: 200px;
            }
        }
        
        /* SIDEBAR MENU */
        .sidebar-menu {
            padding: 1rem;
        }
        
        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            margin-bottom: 0.5rem;
        }
        
        .nav-link-custom:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .nav-link-custom.active {
            background: rgba(255,255,255,0.2);
            color: white;
            font-weight: 600;
        }
        
        .nav-icon {
            width: 20px;
            text-align: center;
        }
        
        /* NOTIFICATION BADGE */
        .notification-badge {
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            top: -5px;
            right: -5px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar-custom">
        <div class="navbar-content">
            <!-- Page Title -->
            <div class="navbar-title">
                <h5 class="mb-0 text-dark">@yield('page-title', 'Dashboard')</h5>
            </div>
            
            <!-- Search Bar -->
            <div class="navbar-search">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search assets...">
                    <button class="btn btn-outline-primary" type="button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            
            <!-- User Menu -->
            <div class="navbar-user">
                <!-- Notifications -->
                <div class="position-relative">
                    <button class="btn btn-outline-secondary border-0 position-relative">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">3</span>
                    </button>
                </div>
                
                <!-- User Profile -->
                <div class="dropdown">
                    <button class="btn border-0 dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                        <div class="user-avatar me-2">
                            <span>A</span>
                        </div>
                        <span class="d-none d-md-inline">Admin User</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-menu">
            <!-- Brand Logo -->
            <div class="text-center mb-4">
                <h5 class="text-white">
                    <i class="fas fa-boxes me-2"></i>
                    <span class="nav-text">AssetPro</span>
                </h5>
            </div>
            
            <!-- Navigation Menu -->
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link-custom {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt nav-icon"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom {{ request()->is('assets') && !request()->is('assets/create') ? 'active' : '' }}" href="{{ route('assets.index') }}">
                        <i class="fas fa-boxes nav-icon"></i>
                        <span class="nav-text">Manage Assets</span>
                        <span class="badge bg-light text-primary ms-auto">{{ \App\Models\Asset::count() }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link-custom {{ request()->is('assets/create') ? 'active' : '' }}" href="{{ route('assets.create') }}">
                        <i class="fas fa-plus-circle nav-icon"></i>
                        <span class="nav-text">Add Asset</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')
</body>
</html>