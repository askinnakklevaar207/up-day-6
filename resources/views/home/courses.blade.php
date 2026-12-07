@extends('layouts.app')
@section('title', 'Все курсы — Учусь.РФ')
@section('content')

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <img src="{{ asset('images/logos/all-courses.jpg') }}" alt="Все курсы" class="mb-3" style="max-height: 80px;">
            <h1>Все курсы</h1>
            <p class="lead">Выберите подходящую программу обучения</p>
        </div>

        <div class="row g-4">
            @foreach($courses as $course)
            <div class="col-md-4">
                <div class="card course-card h-100">
                    <img src="{{ asset($course->image) }}" class="card-img-top" alt="{{ $course->title }}">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">{{ $course->type }}</span>
                        <h3 class="card-title">{{ $course->title }}</h3>
                        <p class="card-text small-text">{{ $course->description }}</p>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span><strong>{{ $course->duration_hours }} ч.</strong></span>
                            <span class="fs-5 fw-bold text-primary">{{ number_format($course->price, 0, ',', ' ') }} ₽</span>
                        </div>
                        @auth
                            <a href="{{ route('application.create') }}" class="btn btn-primary-brand w-100">Записаться</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-brand w-100">Войти для записи</a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5" style="background-color: var(--color-context);">
    <div class="container">
        <h2 class="text-center section-title">Наши аудитории</h2>
        <div class="row g-3">
            <div class="col-md-4"><img src="{{ asset('images/rooms/panorama.jpg') }}" class="img-fluid rounded" alt="Аудитория"></div>
            <div class="col-md-4"><img src="{{ asset('images/rooms/white-conference.jpg') }}" class="img-fluid rounded" alt="Конференц-зал"></div>
            <div class="col-md-4"><img src="{{ asset('images/rooms/geo.webp') }}" class="img-fluid rounded" alt="Аудитория"></div>
        </div>
    </div>
</section>

@endsection