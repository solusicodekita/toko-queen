<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Login') - Toko Queen</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    @stack('react-css-include')
    
    <style>
        :root {
            --primary-color: #6366f1;
            --secondary-color: #f59e0b;
            --accent-color: #8b5cf6;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #1f2937;
            --light-color: #f9fafb;
            --border-radius: 16px;
            --box-shadow: 0 8px 32px rgba(99,102,241,0.12);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 25%, #a855f7 50%, #c084fc 75%, #e879f9 100%);
            min-height: 100vh;
            color: var(--dark-color);
            line-height: 1.6;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color)) !important;
            box-shadow: var(--box-shadow);
            backdrop-filter: blur(20px);
            border-bottom: 2px solid rgba(245, 158, 11, 0.2);
        }
        
        .navbar .navbar-brand {
            color: var(--secondary-color) !important;
            font-weight: 800;
            letter-spacing: 2px;
            font-size: 1.5rem;
            text-shadow: 0 2px 4px rgba(245, 158, 11, 0.3);
            display: flex;
            align-items: center;
            gap: 12px;
            transition: var(--transition);
        }
        
        .navbar .navbar-brand:hover {
            transform: translateY(-2px);
            text-shadow: 0 4px 8px rgba(245, 158, 11, 0.5);
        }
        
        .navbar .navbar-brand .logo-img {
            height: 35px;
            width: auto;
            filter: drop-shadow(0 2px 4px rgba(245, 158, 11, 0.4));
            transition: var(--transition);
            border-radius: 6px;
            padding: 2px;
            background: rgba(245, 158, 11, 0.1);
        }
        
        .navbar .navbar-brand:hover .logo-img {
            transform: scale(1.05);
            filter: drop-shadow(0 4px 8px rgba(245, 158, 11, 0.6));
        }
        
        .navbar .navbar-brand .brand-text {
            background: linear-gradient(135deg, var(--secondary-color), #f97316);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 900;
            letter-spacing: 3px;
        }
        
        .navbar .nav-link, 
        .navbar .dropdown-toggle {
            color: #fff !important;
            font-weight: 600;
            transition: var(--transition);
        }
        
        .navbar .nav-link.active, 
        .navbar .nav-link:focus, 
        .navbar .nav-link:hover {
            color: var(--secondary-color) !important;
            transform: translateY(-2px);
        }
        
        .dropdown-menu {
            border-radius: var(--border-radius);
            border: none;
            box-shadow: var(--box-shadow);
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
        }
        
        .dropdown-item {
            transition: var(--transition);
            border-radius: 8px;
            margin: 2px 8px;
        }
        
        .dropdown-item:hover {
            background: rgba(13, 71, 161, 0.1);
            color: var(--primary-color);
            transform: translateX(4px);
        }
        
        .navbar-toggler {
            border: none;
            color: var(--secondary-color);
        }
        
        .navbar-toggler:focus {
            box-shadow: none;
        }
        
        main {
            min-height: calc(100vh - 80px);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar .navbar-brand {
                font-size: 1.25rem;
                gap: 8px;
            }
            
            .navbar .navbar-brand .logo-img {
                height: 30px;
            }
            
            .navbar .navbar-brand .brand-text {
                font-size: 1.1rem;
            }
            
            main {
                padding: 1rem;
            }
        }
        
        @media (max-width: 576px) {
            .navbar .navbar-brand {
                font-size: 1rem;
                gap: 6px;
            }
            
            .navbar .navbar-brand .logo-img {
                height: 28px;
            }
            
            .navbar .navbar-brand .brand-text {
                font-size: 1rem;
                letter-spacing: 1px;
            }
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md shadow-sm">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                                            <img src="{{ asset('images/tokoqueen2.png') }}" alt="Toko Queen Logo" class="logo-img">
                    <span class="brand-text">Toko Queen</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto"></ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">
                                        <i class="fas fa-sign-in-alt me-1"></i>{{ __('Login') }}
                                    </a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <i class="fas fa-user-circle me-1"></i>
                                    {{ Auth::user()->fullname ?? Auth::user()->name ?? Auth::user()->email }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i>{{ __('Logout') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('react-js-include')
</body>
</html>
