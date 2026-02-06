<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Management System</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }

        .main-container {
            flex: 1 0 auto;
            padding-top: 20px;
            padding-bottom: 20px;
        }

        .container {
            max-width: 1200px;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .nav-link.active {
            font-weight: bold;
            color: #0d6efd !important;
        }

        footer {
            flex-shrink: 0;
            padding: 20px 0;
            text-align: center;
            color: #6c757d;
        }

        
        #flash-messages {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 1055;
        }

        .toast {
            min-width: 250px;
            border-radius: 0.5rem;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
        }

        .toast-body {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .toast-body .icon {
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="container">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 rounded">
                <div class="container-fluid">
                    <a class="navbar-brand" href="{{ route('events.index') }}">Event Manager</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('events.index') ? 'active' : '' }}" 
                                   href="{{ route('events.index') }}">All Events</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('events.create') ? 'active' : '' }}" 
                                   href="{{ route('events.create') }}">Create Event</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            @yield('content')
        </div>
    </div>

    <!-- Flash Messages (Modern) -->
    <div id="flash-messages">
        @if(session('success'))
            <div class="toast align-items-center text-bg-success border-0 show mb-2" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <span class="icon">✅</span>
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="toast align-items-center text-bg-danger border-0 show mb-2" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <span class="icon">❌</span>
                        {{ session('error') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="bg-white shadow-sm rounded">
        &copy; {{ date('Y') }} Event Management System. All rights reserved.
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Auto-show and auto-hide toasts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toastElList = [].slice.call(document.querySelectorAll('.toast'));
            toastElList.forEach(function (toastEl) {
                const toast = new bootstrap.Toast(toastEl, { delay: 5000 }); // auto-hide after 5s
                toast.show();
            });
        });
    </script>
</body>
</html>
