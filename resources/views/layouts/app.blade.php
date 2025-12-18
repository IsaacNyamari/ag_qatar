<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Church CMS') }} @hasSection('title')
            | @yield('title')
        @endif
    </title>

    <!-- ======================== -->
    <!-- REQUIRED CDN LINKS -->
    <!-- ======================== -->

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Bootstrap 4.6.1 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css"
        integrity="sha384-zCbKRCUGaJDkqS1kPbPd7TveP5iyJE0EjAuZQTgFLD2ylzuqKfdKlfG/eSrtxUkn" crossorigin="anonymous">

    <!-- AdminLTE 4.2.0 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <!-- FullCalendar 5.10.1 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css">

    <!-- Select2 (Optional) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css">

    <!-- Summernote (Optional) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css">

    <!-- DataTables (Optional) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.bootstrap4.min.css">

    <!-- ======================== -->
    <!-- CUSTOM STYLES -->
    <!-- ======================== -->
    <style>
        :root {
            --church-primary: #4361ee;
            --church-secondary: #3a0ca3;
            --church-accent: #f72585;
            --church-success: #4ade80;
            --church-info: #38bdf8;
            --church-warning: #fbbf24;
            --church-danger: #f87171;
        }

        /* Church Theme Overrides */
        .bg-church-primary {
            background-color: var(--church-primary) !important;
        }

        .text-church-primary {
            color: var(--church-primary) !important;
        }

        .border-church-primary {
            border-color: var(--church-primary) !important;
        }

        .bg-church-secondary {
            background-color: var(--church-secondary) !important;
        }

        .text-church-secondary {
            color: var(--church-secondary) !important;
        }

        .bg-church-accent {
            background-color: var(--church-accent) !important;
        }

        .text-church-accent {
            color: var(--church-accent) !important;
        }

        /* Sidebar Customization */
        [class*="sidebar-dark-"] {
            background-color: #1e293b;
        }

        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active,
        .sidebar-light-primary .nav-sidebar>.nav-item>.nav-link.active {
            background-color: var(--church-primary);
            color: #fff;
        }

        /* Custom Scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        /* Church Logo */
        .church-logo {
            font-family: 'Georgia', serif;
            font-weight: bold;
            font-size: 1.5rem;
            background: linear-gradient(135deg, var(--church-primary) 0%, var(--church-secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Card Enhancements */
        .card-church {
            border-top: 4px solid var(--church-primary);
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .card-church .card-header {
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        /* Stats Cards */
        .stats-card {
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .stats-card .icon {
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 3rem;
            opacity: 0.2;
            z-index: 0;
        }

        .stats-card .inner {
            position: relative;
            z-index: 1;
        }

        /* Sermon Cards */
        .sermon-card {
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        .sermon-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            border-color: var(--church-primary);
        }

        /* Prayer Request Cards */
        .prayer-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-left: 4px solid var(--church-primary);
            border-radius: 8px;
        }

        /* Donation Cards */
        .donation-card {
            background: linear-gradient(135deg, #f0fff4 0%, #dcffe4 100%);
            border: 1px solid #c6f6d5;
            border-radius: 8px;
        }

        /* Activity Feed */
        .activity-item {
            display: flex;
            align-items: flex-start;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-item .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .activity-item .activity-content {
            flex: 1;
        }

        /* Loading Spinner */
        .church-spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid var(--church-primary);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: church-spin 1s linear infinite;
        }

        @keyframes church-spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Button Enhancements */
        .btn-church-primary {
            background: linear-gradient(135deg, var(--church-primary) 0%, var(--church-secondary) 100%);
            border: none;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-church-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
        }

        /* Badge Styles */
        .badge-church {
            background: linear-gradient(135deg, var(--church-primary) 0%, var(--church-secondary) 100%);
            color: white;
        }

        /* Progress Bar */
        .progress-church .progress-bar {
            background: linear-gradient(135deg, var(--church-primary) 0%, var(--church-secondary) 100%);
        }

        /* Table Styles */
        .table-church thead {
            background: linear-gradient(135deg, var(--church-primary) 0%, var(--church-secondary) 100%);
            color: white;
        }

        .table-church thead th {
            border: none;
        }

        /* Calendar Customization */
        .fc-event {
            border-radius: 4px;
            border: none;
            padding: 2px 4px;
        }

        .fc-event-primary {
            background-color: var(--church-primary) !important;
            border-color: var(--church-primary) !important;
        }

        .fc-event-secondary {
            background-color: var(--church-secondary) !important;
            border-color: var(--church-secondary) !important;
        }

        .fc-event-accent {
            background-color: var(--church-accent) !important;
            border-color: var(--church-accent) !important;
        }

        /* Print Styles */
        @media print {
            .no-print {
                display: none !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }

        /* Dark Mode Support */
        .dark-mode .card-church {
            background: #2d3748;
            color: #e2e8f0;
        }

        .dark-mode .stats-card {
            background: #2d3748;
            color: #e2e8f0;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .church-logo {
                font-size: 1.2rem;
            }

            .stats-card .icon {
                font-size: 2rem;
            }

            .activity-item .activity-icon {
                width: 30px;
                height: 30px;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- ======================== -->
        <!-- REQUIRED JAVASCRIPT CDN -->
        <!-- ======================== -->

        <!-- jQuery 3.6.0 -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
            integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <!-- Bootstrap 4.6.1 Bundle (includes Popper) -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-fQybjgWLrvvRgtW6bFlB7jaZrFsaBXjsOMm/tB9LTS58ONXgqbR9W8oWht/amnpF" crossorigin="anonymous">
        </script>

        <!-- AdminLTE 4.2.0 -->
        <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

        <!-- Chart.js 3.7.1 -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>

        <!-- FullCalendar 5.10.1 -->
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js"></script>

        <!-- Optional Libraries -->
        <!-- Select2 -->
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

        <!-- Summernote -->
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>

        <!-- DataTables -->
        <link rel="stylesheet" href="https://cdn.datatables.net/2.3.5/css/dataTables.dataTables.min.css">
        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap4.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap4.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>

        <!-- SweetAlert2 (Optional) -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <!-- Moment.js (for date handling) -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>

        <!-- ======================== -->
        <!-- REST OF THE LAYOUT -->
        <!-- ======================== -->

        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <div class="church-spinner"></div>
            <p class="mt-2">Loading Church CMS...</p>
        </div>

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="{{ route('home') }}" class="nav-link">Website</a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <!-- Messages Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-comments"></i>
                        <span class="badge badge-danger navbar-badge">3</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <a href="#" class="dropdown-item">
                            <div class="media">
                                <div class="media-body">
                                    <h3 class="dropdown-item-title">
                                        New Message
                                        <span class="float-right text-sm text-primary"><i
                                                class="fas fa-star"></i></span>
                                    </h3>
                                    <p class="text-sm">You have a new message</p>
                                    <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> Just now</p>
                                </div>
                            </div>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item dropdown-footer">See All Messages</a>
                    </div>
                </li>

                <!-- Notifications Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-bell"></i>
                        <span class="badge badge-warning navbar-badge">15</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <span class="dropdown-header">15 Notifications</span>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-users mr-2"></i> 8 new members joined
                            <span class="float-right text-muted text-sm">12 mins</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
                    </div>
                </li>

                <!-- User Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-user"></i>
                        <span class="ml-2 d-none d-sm-inline">{{ auth()->user()->name }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <div class="dropdown-item text-center py-2">
                            <div class="image">
                                <div class="h-16 w-16 rounded-full bg-church-primary flex items-center justify-center text-white font-bold mx-auto"
                                    style="width: 60px; height: 60px; font-size: 24px;">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            </div>
                            <h4 class="mb-1 mt-2">{{ auth()->user()->name }}</h4>
                            <small class="text-muted">{{ auth()->user()->email }}</small>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('profile') }}" class="dropdown-item">
                            <i class="fas fa-user mr-2"></i> Profile
                        </a>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-cog mr-2"></i> Settings
                        </a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}" class="dropdown-item">
                            @csrf
                            <button type="submit" class="btn btn-link p-0 text-left w-100 text-dark">
                                <i class="fas fa-sign-out-alt mr-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </li>

                <!-- Fullscreen Toggle -->
                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Sidebar -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="index3.html" class="brand-link">

                <span class="brand-text font-weight-light">AdminLTE 3</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user panel (optional) -->


                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        <!-- Add icons to the links using the .nav-icon class
             with font-awesome or any other icon font library -->
                        {{-- <li class="nav-item menu-open">
                            <a href="#" class="nav-link active">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>
                                    Starter Pages
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="#" class="nav-link active">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Active Page</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Inactive Page</p>
                                    </a>
                                </li>
                            </ul>
                        </li> --}}
                        <li class="nav-item">
                            <a href="{{ route('admin.sermons.index') }}" class="nav-link">
                                <i class="fas fa-church"></i>
                                <p>
                                    Sermons
                                    {{-- <span class="right badge badge-danger">New</span> --}}
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.events') }}" class="nav-link">
                                <i class="fas fa-calendar"></i>
                                <p>
                                    Events
                                    {{-- <span class="right badge badge-danger">New</span> --}}
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.users') }}" class="nav-link">
                                <i class="fas fa-users"></i>
                                <p>
                                    Users
                                    {{-- <span class="right badge badge-danger">New</span> --}}
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.settings.index') }}" class="nav-link">
                                <i class="fas fa-cog"></i>
                                <p>
                                    Settings
                                    {{-- <span class="right badge badge-danger">New</span> --}}
                                </p>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>


        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Content Header -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">@yield('title', 'Dashboard')</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                @yield('breadcrumbs')
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <section class="content">
                <div class="container-fluid">
                    <!-- Alerts -->
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    @yield('content')
                </div>
            </section>
        </div>

        <!-- Footer -->
        <footer class="main-footer">
            <strong>Copyright &copy; {{ date('Y') }} <a
                    href="#">{{ config('app.name', 'Church CMS') }}</a>.</strong>
            All rights reserved.
            <div class="float-right d-none d-sm-inline-block">
                <b>Version</b> 2.0.0
            </div>
        </footer>
    </div>

    <!-- ======================== -->
    <!-- INITIALIZATION SCRIPT -->
    <!-- ======================== -->
    <script>
        // Initialize when document is ready
        $(document).ready(function() {
            // Hide preloader
            $('.preloader').fadeOut('slow');

            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();

            // Initialize popovers
            $('[data-toggle="popover"]').popover();

            // Auto-dismiss alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);

            // Initialize Select2 if present
            if ($.fn.select2) {
                $('.select2').select2({
                    theme: 'bootstrap4'
                });
            }

            // Initialize Summernote if present
            if ($.fn.summernote) {
                $('.summernote').summernote({
                    height: 200,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'underline', 'clear']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture', 'video']],
                        ['view', ['fullscreen', 'codeview', 'help']]
                    ]
                });
            }

            // Initialize DataTables if present
            if ($.fn.DataTable) {
                $('.datatable').DataTable({
                    responsive: true,
                    pageLength: 25,
                    language: {
                        search: "_INPUT_",
                        searchPlaceholder: "Search..."
                    }
                });
            }

            // Church-specific initialization
            initializeChurchFeatures();
        });

        // Church-specific features initialization
        function initializeChurchFeatures() {
            // Animate stats numbers
            $('.stats-number').each(function() {
                var $this = $(this);
                var countTo = $this.attr('data-count');
                if (countTo) {
                    $({
                        countNum: $this.text()
                    }).animate({
                        countNum: countTo
                    }, {
                        duration: 2000,
                        easing: 'swing',
                        step: function() {
                            $this.text(Math.floor(this.countNum));
                        },
                        complete: function() {
                            $this.text(this.countNum);
                        }
                    });
                }
            });

            // Initialize sermon players
            $('.sermon-play-btn').click(function() {
                var $player = $(this).closest('.sermon-player');
                var $audio = $player.find('audio')[0];
                var $btn = $(this);

                if ($audio.paused) {
                    $audio.play();
                    $btn.html('<i class="fas fa-pause"></i> Pause');
                    $btn.removeClass('btn-primary').addClass('btn-warning');
                } else {
                    $audio.pause();
                    $btn.html('<i class="fas fa-play"></i> Play');
                    $btn.removeClass('btn-warning').addClass('btn-primary');
                }
            });

            // Prayer request counter
            $('.prayer-counter').click(function() {
                var $counter = $(this);
                var currentCount = parseInt($counter.text());
                var newCount = currentCount + 1;

                $counter.text(newCount);
                $counter.addClass('text-success');

                setTimeout(function() {
                    $counter.removeClass('text-success');
                }, 1000);
            });

            // Initialize calendar if present
            if (typeof FullCalendar !== 'undefined') {
                var calendarEl = document.getElementById('churchCalendar');
                if (calendarEl) {
                    var calendar = new FullCalendar.Calendar(calendarEl, {
                        initialView: 'dayGridMonth',
                        headerToolbar: {
                            left: 'prev,next today',
                            center: 'title',
                            right: 'dayGridMonth,timeGridWeek,listMonth'
                        },
                        events: '/api/events', // Your events endpoint
                        eventClassNames: function(arg) {
                            return ['fc-event-' + arg.event.extendedProps.type];
                        }
                    });
                    calendar.render();
                }
            }

            // Initialize charts if present
            if (typeof Chart !== 'undefined') {
                // Ministry participation chart
                var ministryCtx = document.getElementById('ministryChart');
                if (ministryCtx) {
                    new Chart(ministryCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Children', 'Youth', 'Women', 'Men', 'Worship'],
                            datasets: [{
                                data: [35, 28, 42, 25, 18],
                                backgroundColor: [
                                    'var(--church-primary)',
                                    'var(--church-accent)',
                                    'var(--church-info)',
                                    'var(--church-secondary)',
                                    'var(--church-success)'
                                ]
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }
                    });
                }

                // Attendance trend chart
                var attendanceCtx = document.getElementById('attendanceChart');
                if (attendanceCtx) {
                    new Chart(attendanceCtx, {
                        type: 'line',
                        data: {
                            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                            datasets: [{
                                label: 'Sunday Attendance',
                                data: [120, 135, 142, 130, 155, 165],
                                borderColor: 'var(--church-primary)',
                                backgroundColor: 'rgba(67, 97, 238, 0.1)',
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: false
                                }
                            }
                        }
                    });
                }
            }
        }

        // Livewire compatibility
        document.addEventListener('livewire:load', function() {
            Livewire.hook('message.processed', (message, component) => {
                // Re-initialize church features after Livewire updates
                initializeChurchFeatures();

                // Re-initialize AdminLTE components
                if ($.fn.tooltip) $('[data-toggle="tooltip"]').tooltip();
                if ($.fn.select2) $('.select2').select2({
                    theme: 'bootstrap4'
                });
                if ($.fn.DataTable) $('.datatable').DataTable().draw();
            });
        });

        // Helper function for church-themed confirmations
        function churchConfirm(message, callback) {
            Swal.fire({
                title: 'Are you sure?',
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: 'var(--church-primary)',
                cancelButtonColor: 'var(--church-danger)',
                confirmButtonText: 'Yes, proceed',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed && callback) {
                    callback();
                }
            });
        }

        // Export functions globally
        window.churchCMS = {
            confirm: churchConfirm,
            initialize: initializeChurchFeatures
        };
        new DataTable('#myTable');
    </script>

    @stack('scripts')
</body>

</html>
