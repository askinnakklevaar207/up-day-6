@extends('layouts.app')
@section('title', 'Учусь.РФ — Дистанционное обучение')
@section('content')

<section class="hero-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="mb-4">Дистанционное обучение — ваш выбор</h1>
                <p class="lead mb-4">Повышение квалификации, переподготовка и курсы по охране труда в удобном формате онлайн.</p>
                <a href="{{ route('courses') }}" class="btn btn-light btn-lg me-2">Смотреть курсы</a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Регистрация</a>
                @endguest
            </div>
            <div class="col-md-6 text-center">
                <img src="{{ asset('images/banners/distance.webp') }}" alt="Дистанционное обучение" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="text-center section-title">Наши направления</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4 h-100 text-center">
                    <img src="{{ asset('images/icons/laptop.png') }}" alt="Дистанционное обучение" class="feature-icon mx-auto">
                    <h3>Дистанционное обучение</h3>
                    <p class="small-text">Учитесь в удобное время из любой точки мира. Все курсы доступны онлайн.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100 text-center">
                    <img src="{{ asset('images/banners/checklist.jpg') }}" alt="Направления" class="img-fluid mb-3" style="max-height: 150px;">
                    <h3>Три направления</h3>
                    <p class="small-text">Переподготовка, повышение квалификации и сертификация — всё в одном месте.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100 text-center">
                    <img src="{{ asset('images/icons/hand-home.png') }}" alt="Гарантия" class="feature-icon mx-auto">
                    <h3>Гарантия качества</h3>
                    <p class="small-text">Официальные документы государственного образца по окончании обучения.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background-color: var(--color-context);">
    <div class="container">
        <h2 class="text-center section-title">Популярные курсы</h2>
        <div class="row g-4">
            @foreach($courses->take(3) as $course)
            <div class="col-md-4">
                <div class="card course-card h-100">
                    <img src="{{ asset($course->image) }}" class="card-img-top" alt="{{ $course->title }}">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">{{ $course->type }}</span>
                        <h3 class="card-title">{{ $course->title }}</h3>
                        <p class="card-text small-text">{{ $course->description }}</p>
                        <p class="mb-1"><strong>{{ $course->duration_hours }} часов</strong></p>
                        <p class="mb-3"><strong>{{ number_format($course->price, 0, ',', ' ') }} ₽</strong></p>
                        <a href="{{ route('application.create') }}" class="btn btn-primary-brand w-100">Записаться</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('courses') }}" class="btn btn-outline-brand btn-lg">Все курсы</a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <img src="{{ asset('images/banners/collage4.webp') }}" alt="О нас" class="img-fluid rounded shadow">
            </div>
            <div class="col-md-6">
                <h2 class="section-title">Почему выбирают нас</h2>
                <ul class="list-unstyled">
                    <li class="mb-3">✓ Более 10 000 выпускников</li>
                    <li class="mb-3">✓ Лицензированные программы</li>
                    <li class="mb-3">✓ Опытные преподаватели</li>
                    <li class="mb-3">✓ Гибкий график обучения</li>
                    <li class="mb-3">✓ Поддержка 24/7</li>
                </ul>
                <a href="{{ route('about') }}" class="btn btn-primary-brand">Подробнее о нас</a>
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background-color: var(--color-accent); color: white;">
    <div class="container text-center">
        <img src="{{ asset('images/banners/invite.jpg') }}" alt="Приглашаем на курсы" class="img-fluid rounded mb-4" style="max-height: 300px;">
        <h2 class="mb-3">Приглашаем на курсы повышения квалификации</h2>
        <p class="lead mb-4">Начните обучение уже сегодня и получите документ установленного образца.</p>
        @guest
            <a href="{{ route('register') }}" class="btn btn-light btn-lg">Зарегистрироваться</a>
        @else
            <a href="{{ route('application.create') }}" class="btn btn-light btn-lg">Подать заявку</a>
        @endguest
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="card p-4">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <img src="{{ asset('images/banners/working.webp') }}" alt="Рабочие профессии" class="img-fluid rounded">
                </div>
                <div class="col-md-8">
                    <h2 class="section-title mb-3">Рабочие профессии и специальности</h2>
                    <p class="mb-3">Подготовка, переподготовка и повышение квалификации по рабочим специальностям. Получите востребованную профессию и уверенно смотрите в будущее.</p>
                    <p class="small-text mb-0"><strong>ЗНАТЬ. УМЕТЬ. ДОБИВАТЬСЯ.</strong></p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection