<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام الحضور والغياب</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            /* transition: all 0.3s ease; */
        }
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            /* transition: all 0.3s ease; */
        }
        .sidebar .nav-link {
            color: #fff;
            /* transition: all 0.3s ease; */
        }
        .sidebar .nav-link:hover {
            background-color: #495057;
            /* transition: all 0.3s ease; */
        }
         /* الوضع الداكن */
        /* [data-bs-theme="dark"] {
            --bs-body-bg: #1a1a1a;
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
        } */
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block sidebar collapse bg-dark">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('dashboard') }}">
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
                                <i class="bi bi-diagram-3 me-2"></i>
                                المستويات
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('groups.index') }}">
                                <i class="bi bi-diagram-3 me-2"></i>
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
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
                    <div class="container-fluid">
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" onclick="toggleSidebar()">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav ms-auto">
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
                </nav>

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
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('d-none');
            sidebar.classList.toggle('d-block');
        }

        // إغلاق السايدبار عند النقر خارجها في الشاشات الصغيرة
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const navbarToggler = document.querySelector('.navbar-toggler');

            if (window.innerWidth < 768) {
                if (!sidebar.contains(event.target) && !navbarToggler.contains(event.target)) {
                    sidebar.classList.add('d-none');
                    sidebar.classList.remove('d-block');
                }
            }
        });

        // إعادة تعيين السايدبار عند تغيير حجم الشاشة
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth >= 768) {
                sidebar.classList.remove('d-none', 'd-block');
            } else {
                sidebar.classList.add('d-none');
            }
        });
    </script>
</body>
</html>
