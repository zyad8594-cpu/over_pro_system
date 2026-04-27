<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - نظام الحضور</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: all 0.3s ease;
        }

        /* الوضع الداكن */
        [data-bs-theme="dark"] {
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

        [data-bs-theme="dark"] .bg-light {
            background-color: #1a1a1a !important;
        }

        .theme-switcher {
            position: absolute;
            top: 1rem;
            left: 1rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 50%;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .theme-switcher:hover {
            background-color: rgba(0, 0, 0, 0.1);
        }

        [data-bs-theme="dark"] .theme-switcher:hover {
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
    </style>
</head>
<body class="bg-light">
    <!-- زر تبديل الوضع الداكن -->
    <div class="theme-switcher" id="themeSwitcher" title="تبديل الوضع الداكن">
        <i class="bi bi-sun-fill light-mode-icon fs-5"></i>
        <i class="bi bi-moon-fill dark-mode-icon fs-5"></i>
    </div>

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <h2 class="card-title text-center mb-4">إنشاء حساب جديد</h2>

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label">الاسم</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">كلمة المرور</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                       id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
                                <input type="password" class="form-control"
                                       id="password_confirmation" name="password_confirmation" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">إنشاء حساب</button>
                        </form>

                        <div class="text-center mt-3">
                            <a href="{{ route('login') }}">لديك حساب؟ سجل الدخول</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // إدارة الوضع الداكن
        document.addEventListener('DOMContentLoaded', function() {
            const themeSwitcher = document.getElementById('themeSwitcher');
            const htmlElement = document.documentElement;

            // التحقق من التفضيل المحفوظ
            const savedTheme = localStorage.getItem('theme') || 'light';
            htmlElement.setAttribute('data-bs-theme', savedTheme);

            // تحديث الأيقونة بناءً على الوضع الحالي
            updateThemeIcon(savedTheme);

            // تبديل الوضع عند النقر
            themeSwitcher.addEventListener('click', function() {
                const currentTheme = htmlElement.getAttribute('data-bs-theme');
                const newTheme = currentTheme === 'light' ? 'dark' : 'light';

                htmlElement.setAttribute('data-bs-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateThemeIcon(newTheme);
            });

            function updateThemeIcon(theme) {
                const lightIcon = document.querySelector('.light-mode-icon');
                const darkIcon = document.querySelector('.dark-mode-icon');

                if (theme === 'dark') {
                    lightIcon.style.display = 'none';
                    darkIcon.style.display = 'inline-block';
                } else {
                    lightIcon.style.display = 'inline-block';
                    darkIcon.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>
