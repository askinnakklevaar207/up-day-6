<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Учусь.РФ')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary: #007bff;
            --color-accent: #0d47a1;
            --color-bg: #ced4da;
            --color-context: #dee2e6;
            --color-white: #ffffff;
        }
        * { font-family: 'Inter', sans-serif; }
        body {
            background-color: var(--color-bg);
            color: #212529;
            font-size: 16px;
        }
        h1 { font-size: 36px; font-weight: 700; }
        h2, h3 { font-size: 24px; font-weight: 600; }
        .small-text { font-size: 12px; font-weight: 300; }
        .navbar { background-color: var(--color-accent) !important; }
        .navbar-brand { color: var(--color-white) !important; font-weight: 700; font-size: 24px; }
        .nav-link { color: rgba(255,255,255,0.85) !important; font-weight: 400; }
        .nav-link:hover { color: var(--color-white) !important; }
        .btn-primary-brand {
            background-color: var(--color-primary);
            border-color: var(--color-primary);
            color: var(--color-white);
        }
        .btn-primary-brand:hover {
            background-color: var(--color-accent);
            border-color: var(--color-accent);
            color: var(--color-white);
        }
        .btn-outline-brand {
            border-color: var(--color-primary);
            color: var(--color-primary);
        }
        .btn-outline-brand:hover {
            background-color: var(--color-primary);
            color: var(--color-white);
        }
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            background-color: var(--color-white);
        }
        .hero-banner {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
            color: var(--color-white);
            padding: 80px 0;
        }
        .section-title {
            color: var(--color-accent);
            margin-bottom: 40px;
        }
        .course-card img {
            height: 200px;
            object-fit: cover;
        }
        .badge-new { background-color: var(--color-primary); }
        .badge-progress { background-color: #ffc107; color: #000; }
        .badge-completed { background-color: #6c757d; }
        footer {
            background-color: var(--color-accent);
            color: var(--color-white);
            padding: 40px 0 20px;
        }
        footer a { color: rgba(255,255,255,0.8); text-decoration: none; }
        footer a:hover { color: var(--color-white); }
        .social-icons img { width: 32px; height: 32px; margin-right: 10px; }
        .feature-icon { width: 80px; height: 80px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logos/uchis.png') }}" alt="Учусь.РФ" height="32" class="me-2">
                Учусь.РФ
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Главная</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('courses') }}">Курсы</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">О нас</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Личный кабинет</a></li>
                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.index') }}">Админ-панель</a></li>
                        @endif
                        <li class="nav-item"><a class="nav-link" href="{{ route('application.create') }}">Подать заявку</a></li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-light ms-2">Выйти</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Вход</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Регистрация</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @if(session('success'))
            <div class="container mt-3">
                <div class="alert alert-success">{{ session('success') }}</div>
            </div>
        @endif
        @yield('content')
    </main>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Учусь.РФ</h5>
                    <p class="small-text">Портал дистанционного обучения для повышения квалификации, переподготовки и охраны труда.</p>
                </div>
                <div class="col-md-4">
                    <h5>Контакты</h5>
                    <p class="small-text">Email: info@uchus.rf<br>Телефон: +7 (800) 555-35-35</p>
                </div>
                <div class="col-md-4">
                    <h5>Мы в соцсетях</h5>
                    <div class="social-icons">
                        <a href="#"><img src="{{ asset('images/icons/vk_ok.png') }}" alt="VK и OK"></a>
                    </div>
                </div>
            </div>
            <hr class="my-3" style="border-color: rgba(255,255,255,0.2);">
            <p class="text-center small-text mb-0">© 2026 Учусь.РФ. Все права защищены.</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>