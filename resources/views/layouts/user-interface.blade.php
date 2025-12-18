<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'Grace Church') }} - @yield('title', 'Welcome')</title>

    <!-- SEO -->
    <meta name="description"
        content="Welcome to {{ config('app.name', 'Grace Church') }}. A place of worship, fellowship, and growth in Christ.">

    <!-- Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- fontawesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .font-playfair {
            font-family: 'Playfair Display', serif;
        }

        .navbar .nav-link.active {
            font-weight: 600;
            color: #0d6efd;
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- Top Bar -->
    <div class="bg-primary text-white py-2 small">
        <div class="container d-flex justify-content-between">
            <span>📍 Nairobi, Kenya</span>
            <span>📞 +254 700 000 000</span>
        </div>
    </div>

    <!-- Header / Navbar -->
    <header class="bg-white shadow-sm">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container">

                <!-- Logo -->
                <a class="navbar-brand font-playfair fw-bold text-primary" href="{{ route('home') }}">
                    {{ config('app.name', 'Grace Church') }}
                </a>

                <!-- Mobile Toggle -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Links -->
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto">

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                                href="{{ route('home') }}">Home</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                                href="{{ route('about') }}">About</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('sermons') ? 'active' : '' }}"
                                href="{{ route('sermons') }}">Sermons</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('events') ? 'active' : '' }}"
                                href="{{ route('events') }}">Events</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('give') ? 'active' : '' }}"
                                href="{{ route('give') }}">Give</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                                href="{{ route('contact') }}">Contact</a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Page Header -->
    @hasSection('page-header')
        <section class="bg-primary text-white py-5">
            <div class="container">
                <h1 class="font-playfair">@yield('page-header')</h1>
            </div>
        </section>
    @endif

    <!-- Main Content -->
    <main class="">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-light mt-5">
        <div class="container py-5">
            <div class="row g-4">

                <!-- About -->
                <div class="col-md-4">
                    <h5 class="fw-semibold">
                        {{ config('app.name', 'Grace Church') }}
                    </h5>
                    <p class="small text-secondary">
                        A Christ-centered church committed to worship, discipleship,
                        and community transformation.
                    </p>
                </div>

                <!-- Quick Links -->
                <div class="col-md-4">
                    <h5 class="fw-semibold">Quick Links</h5>
                    <ul class="list-unstyled small">
                        <li class="mb-2">
                            <a href="{{ route('home') }}" class="text-light text-decoration-none">Home</a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('events') }}" class="text-light text-decoration-none">Events</a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('give') }}" class="text-light text-decoration-none">Give</a>
                        </li>
                        <li>
                            <a href="{{ route('contact') }}" class="text-light text-decoration-none">Contact</a>
                        </li>
                    </ul>
                </div>

                <!-- Service Times -->
                <div class="col-md-4">
                    <h5 class="fw-semibold">Service Times</h5>
                    <p class="small mb-1">Sunday Service: 9:00 AM – 12:00 PM</p>
                    <p class="small mb-0">Midweek Fellowship: Wednesday 6:00 PM</p>
                </div>

            </div>
        </div>

        <div class="border-top border-secondary text-center py-3 small text-secondary">
            © {{ now()->year }} {{ config('app.name', 'Grace Church') }}. All rights reserved.
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>

</html>
