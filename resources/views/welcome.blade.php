<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
        }
        .card-custom {
            border-radius: 1rem;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }
        .btn-custom {
            padding: 0.6rem 1.5rem;
            border-radius: 0.5rem;
            transition: 0.3s;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">

                <div class="card card-custom bg-white border-0">
                    <div class="card-body p-5 text-center">

                        <!-- App Title -->
                        <h1 class="h3 mb-3 fw-bold text-dark">
                            {{ config('app.name', 'Laravel') }}
                        </h1>
                        <p class="text-muted mb-4">
                            Welcome to {{ config('app.name', 'Laravel') }}. Please log in or register to continue.
                        </p>

                        <!-- Navigation -->
                        @if (Route::has('login'))
                            <div class="d-flex justify-content-center gap-3">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-custom">
                                        Dashadboard
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-custom">
                                        Log in
                                    </a>

                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="btn btn-success btn-custom">
                                            Register
                                        </a>
                                    @endif
                                @endauth
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
