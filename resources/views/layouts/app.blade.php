<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Manajemen Buku')</title>
    
    <!-- Critical CSS inline to prevent white flash -->
    <style>
        /* Immediate background to prevent white flash */
        html {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
            background-attachment: fixed !important;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
            background-attachment: fixed !important;
            margin: 0 !important;
            padding: 0 !important;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            opacity: 0;
            transition: opacity 0.15s ease-in;
        }
        
        body.loaded {
            opacity: 1;
        }
    </style>
    
    <!-- Preload critical resources -->
    <link rel="preload" href="{{ asset('digital_book.ico') }}" as="image" type="image/x-icon">
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" as="style">
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" as="style">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('digital_book.ico') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('digital_book.ico') }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --card-shadow: 0 10px 25px rgba(0,0,0,0.1);
            --hover-transform: translateY(-2px);
        }
        
        * {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            margin: 0 !important;
            padding: 0 !important;
            height: 100%;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            background-attachment: fixed;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            background-attachment: fixed;
            background-repeat: no-repeat;
            background-size: 100% 100%;
            min-height: 100vh;
            padding-top: 120px; /* Increased space for fixed navbar */
            overflow-x: hidden;
        }
        
        .navbar {
            background: var(--primary-gradient) !important;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            padding: 1rem 0;
            z-index: 1030;
            transition: padding 0.2s ease, box-shadow 0.2s ease;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            margin: 0 !important;
        }
        
        .navbar.sticky-top {
            backdrop-filter: blur(10px);
            background: var(--primary-gradient) !important;
        }
        
        .navbar .container {
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        /* Logo optimization - prevent flicker */
        .navbar-brand img {
            width: 32px;
            height: 32px;
            margin-right: 8px;
            display: inline-block;
            vertical-align: middle;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
            backface-visibility: hidden;
            transform: translateZ(0);
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
        }
        
        .card:hover {
            transform: var(--hover-transform);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }
        
        .btn {
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: var(--primary-gradient);
            border: none;
        }
        
        .btn-primary:hover {
            transform: var(--hover-transform);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .alert {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .container {
            max-width: 1200px;
            background: transparent;
        }
        
        .main-container {
            padding-top: 2rem;
            margin-top: 0;
            background: transparent;
        }
        
        .page-header {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            margin-top: 5rem;
            box-shadow: var(--card-shadow);
        }
        
        .stats-card {
            background: var(--primary-gradient);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
        }
        
        .footer {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            border-top: 1px solid rgba(255,255,255,0.2);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('buku.index') }}">
                <img src="{{ asset('digital_book.ico') }}" alt="Logo" loading="eager">
                Perpustakaan Digital
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('buku.index') ? 'active' : '' }}" 
                           href="{{ route('buku.index') }}">
                            <i class="bi bi-grid me-1"></i> Koleksi Buku
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('buku.create') ? 'active' : '' }}" 
                           href="{{ route('buku.create') }}">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Buku
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container main-container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <footer class="footer mt-5 py-4">
        <div class="container text-center">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="text-primary mb-1">Perpustakaan Digital</h6>
                    <p class="text-muted small mb-0">Kelola koleksi buku Anda dengan mudah</p>
                </div>
                <div class="col-md-6">
                    <p class="text-muted small mb-0">© {{ date('Y') }} Sistem Manajemen Buku by <a href="https://github.com/bnrpmbd" target="_blank">Banar Pambudi</a></p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Immediate body class add to prevent FOUC
        (function() {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function() {
                    document.body.classList.add('loaded');
                });
            } else {
                document.body.classList.add('loaded');
            }
        })();

        // Optimized navbar scroll effect with throttling
        let ticking = false;
        function updateNavbar() {
            const navbar = document.querySelector('.navbar');
            if (navbar) {
                if (window.scrollY > 50) {
                    navbar.style.padding = '0.5rem 0';
                    navbar.style.boxShadow = '0 4px 30px rgba(0,0,0,0.15)';
                } else {
                    navbar.style.padding = '1rem 0';
                    navbar.style.boxShadow = '0 2px 20px rgba(0,0,0,0.1)';
                }
            }
            ticking = false;
        }

        window.addEventListener('scroll', function() {
            if (!ticking) {
                requestAnimationFrame(updateNavbar);
                ticking = true;
            }
        });

        // Ultra-fast page refresh handling
        (function() {
            const homeUrl = '{{ route("buku.index") }}';
            const currentPath = window.location.pathname;
            
            // Immediate check on script execution
            if (performance.navigation.type === 1 && currentPath !== homeUrl && currentPath !== '/') {
                window.location.replace(homeUrl);
                return; // Exit immediately
            }
            
            // Optimized keyboard intercept
            document.addEventListener('keydown', function(e) {
                if ((e.key === 'F5' || (e.ctrlKey && e.key === 'r')) && 
                    currentPath !== homeUrl && currentPath !== '/') {
                    e.preventDefault();
                    e.stopPropagation();
                    window.location.replace(homeUrl);
                }
            }, { passive: false });
        })();

        // Faster page load optimization
        document.addEventListener('DOMContentLoaded', function() {
            // Preload next page resources for faster navigation
            const links = document.querySelectorAll('a[href^="/"]');
            links.forEach(link => {
                link.addEventListener('mouseenter', function() {
                    const href = this.getAttribute('href');
                    if (href && !document.querySelector(`link[href="${href}"]`)) {
                        const prefetch = document.createElement('link');
                        prefetch.rel = 'prefetch';
                        prefetch.href = href;
                        document.head.appendChild(prefetch);
                    }
                }, { once: true });
            });
        });
    </script>
    
    @yield('scripts')
</body>
</html>