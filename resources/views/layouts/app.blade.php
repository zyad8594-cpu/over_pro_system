<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام الحضور والغياب</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: all 0.3s ease;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link {
            color: black;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover {
            background-color: #495057;
        }

        /* الوضع الداكن */
        [data-bs-theme="dark"] {
            --bs-body-bg: #1a1a1aee;
            --bs-body-color: #e9ecef;
            --bs-card-bg: #2d3748;
            --bs-card-color: #e9ecef;
            --bs-border-color: #4a5568;
        }

        [data-bs-theme="dark"] .card {
            background-color: var(--bs-card-bg);
            color: var(--bs-card-color);
            border-color: var(--bs-border-color);
        }

        [data-bs-theme="dark"] .table {
            --bs-table-bg: var(--bs-card-bg);
            --bs-table-color: var(--bs-card-color);
            --bs-table-border-color: var(--bs-border-color);
        }

        [data-bs-theme="dark"] .navbar-light {
            background-color: #2d3748 !important;
        }

        [data-bs-theme="dark"] .sidebar {
            background-color: #2d3748;
        }

        [data-bs-theme="dark"] .sidebar .nav-link:hover {
            background-color: #4a5568;
        }

        .theme-switcher {
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .theme-switcher:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .dark-mode-icon {
            display: none;
        }

        [data-bs-theme="dark"] .light-mode-icon {
            display: none;
        }

        [data-bs-theme="dark"] .dark-mode-icon {
            display: inline-block;
        }

        /* تحسينات إضافية للوضع الداكن */
        [data-bs-theme="dark"] .btn-light {
            background-color: #4a5568;
            border-color: #4a5568;
            color: #e9ecef;
        }

        [data-bs-theme="dark"] .btn-outline-secondary {
            color: #e9ecef;
            border-color: #4a5568;
        }

        [data-bs-theme="dark"] .btn-outline-secondary:hover {
            background-color: #4a5568;
            border-color: #4a5568;
            color: #e9ecef;
        }

        [data-bs-theme="dark"] .form-control {
            background-color: #2d3748;
            border-color: #4a5568;
            color: #e9ecef;
        }

        [data-bs-theme="dark"] .form-control:focus {
            background-color: #2d3748;
            border-color: #63b3ed;
            color: #e9ecef;
            box-shadow: 0 0 0 0.2rem rgba(99, 179, 237, 0.25);
        }

        [data-bs-theme="dark"] .form-select {
            background-color: #2d3748;
            border-color: #4a5568;
            color: #e9ecef;
        }

        [data-bs-theme="dark"] .form-select:focus {
            background-color: #2d3748;
            border-color: #63b3ed;
            color: #e9ecef;
            box-shadow: 0 0 0 0.2rem rgba(99, 179, 237, 0.25);
        }

        [data-bs-theme="dark"] .modal-content {
            background-color: #2d3748;
            color: #e9ecef;
        }

        [data-bs-theme="dark"] .modal-header {
            border-bottom-color: #4a5568;
        }

        [data-bs-theme="dark"] .modal-footer {
            border-top-color: #4a5568;
        }

        [data-bs-theme="dark"] .dropdown-menu {
            background-color: #2d3748;
            border-color: #4a5568;
        }

        [data-bs-theme="dark"] .dropdown-item {
            color: #e9ecef;
        }

        [data-bs-theme="dark"] .dropdown-item:hover {
            background-color: #4a5568;
            color: #e9ecef;
        }

        [data-bs-theme="dark"] .alert-success {
            background-color: #22543d;
            border-color: #2d6a4f;
            color: #d1fae5;
        }

        [data-bs-theme="dark"] .alert-danger {
            background-color: #742a2a;
            border-color: #822727;
            color: #fed7d7;
        }

        [data-bs-theme="dark"] .text-muted {
            color: #a0aec0 !important;
        }

        [data-bs-theme="dark"] i,
        [data-bs-theme="dark"] a {
            color: #fff !important;
        }

        [data-bs-theme="dark"] .sidebar {
            background-color: #2d3748;
            border-color: #4a5568;
            color: #e9ecef;
        }
    </style>
</head>
<body>
    <header id="topbar" class="navbar navbar-light sticky-top bg-light flex-md-nowrap p-0 shadow" >
        <div class="navbar-toggler d-md-none collapsed col-md-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </div>
        <i class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 .text-muted" >نظام الحضور والغياب</i>
        <div class="col-md-7"><input class="form-control form-control-dark w-100 rounded-0 border-0" type="text" placeholder="بحث" aria-label="Search"></div>
        <div class="dropdown ">
            <i class="theme-switcher" id="themeSwitcher" title="تبديل الوضع الداكن">
                                        <i class="bi bi-sun-fill light-mode-icon"></i>
                                        <i class="bi bi-moon-fill dark-mode-icon"></i>
            </i>
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                {{ auth()->user()->name }}
            </a>
            <ul class="dropdown-menu">
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">تسجيل الخروج</button>
                    </form>
                </li>
            </ul>
        </div>

    </header>

    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block sidebar collapse bg-light" >
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 me-2"></i>
                                لوحة التحكم
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('universities.index') }}">
                                <i class="bi bi-building me-2"></i>
                                الجامعات
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('sections.index') }}">
                                <i class="bi bi-diagram-3 me-2"></i>
                                الأقسام
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('levels.index') }}">
                                <i class="bi bi-layers me-2"></i>
                                المستويات
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('groups.index') }}">
                                <i class="bi bi-people-fill me-2"></i>
                                المجموعات
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('students.index') }}">
                                <i class="bi bi-people me-2"></i>
                                الطلاب
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('attendances.index') }}">
                                <i class="bi bi-clipboard-check me-2"></i>
                                الحضور
                            </a>
                        </li>
                    </ul>
                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted text-uppercase">
                        <span>Saved reports</span>
                        <a class="link-secondary" href="#" aria-label="Add a new report">
                            <span data-feather="plus-circle" class="align-text-bottom"></span>
                        </a>
                    </h6>
                    <ul class="nav flex-column mb-2">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 me-2"></i>
                                لوحة التحكم
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('universities.index') }}">
                                <i class="bi bi-building me-2"></i>
                                الجامعات
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('sections.index') }}">
                                <i class="bi bi-diagram-3 me-2"></i>
                                الأقسام
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('levels.index') }}">
                                <i class="bi bi-layers me-2"></i>
                                المستويات
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('groups.index') }}">
                                <i class="bi bi-people-fill me-2"></i>
                                المجموعات
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('students.index') }}">
                                <i class="bi bi-people me-2"></i>
                                الطلاب
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('attendances.index') }}">
                                <i class="bi bi-clipboard-check me-2"></i>
                                الحضور
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main id="main" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                {{-- <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
                    <div class="container-fluid row">
                        <div class="navbar-toggler col-sm-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                            <span class="navbar-toggler-icon"></span>
                        </div>
                        <div class="col-sm-10"></div>
                        <div class="collapse navbar-collapse col-sm-1" id="navbarNav">
                            <ul class="navbar-nav ms-auto">
                                <!-- زر تبديل الوضع الداكن -->
                                <li class="nav-item me-3">
                                    <div class="theme-switcher" id="themeSwitcher" title="تبديل الوضع الداكن">
                                        <i class="bi bi-sun-fill light-mode-icon"></i>
                                        <i class="bi bi-moon-fill dark-mode-icon"></i>
                                    </div>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                        {{ auth()->user()->name }}
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit" class="dropdown-item">تسجيل الخروج</button>
                                            </form>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav> --}}

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>

</body>
</html>
