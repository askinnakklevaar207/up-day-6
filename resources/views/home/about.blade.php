@extends('layouts.app')
@section('title', 'О нас — Учусь.РФ')
@section('content')

<section class="hero-banner py-5">
    <div class="container text-center">
        <h1>О портале Учусь.РФ</h1>
        <p class="lead">Мы создаём доступное качественное образование для каждого</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-md-6">
                <img src="{{ asset('images/people/office-comp.jpg') }}" class="img-fluid rounded shadow" alt="Наша команда">
            </div>
            <div class="col-md-6">
                <h2 class="section-title">Наша миссия</h2>
                <p>Портал «Учусь.РФ» представляет собой информационную систему для записи на онлайн курсы. Мы организуем процесс дистанционного обучения на курсах повышения квалификации, курсах переподготовки и курсах по охране труда.</p>
                <p>Наша цель — сделать качественное образование доступным для каждого специалиста, независимо от его местоположения и графика работы.</p>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card p-4 text-center h-100">
                    <img src="{{ asset('images/icons/laptop.png') }}" class="feature-icon mx-auto" alt="Онлайн">
                    <h3>100%</h3>
                    <p class="small-text mb-0">Онлайн формат</p>
                </div>
            </div>
        </div>

        <h2 class="text-center section-title">Наши аудитории и коворкинги</h2>
        <div class="row g-3">
            <div class="col-md-4"><img src="{{ asset('images/rooms/panorama.jpg') }}" class="img-fluid rounded" alt="Конференц-зал"></div>
    </div>
</section>

<section class="py-5" style="background-color: var(--color-context);">
    <div class="container">
        <h2 class="text-center section-title">Наши преподаватели и студенты</h2>
        <div class="row g-3">
            <div class="col-md-4"><img src="{{ asset('images/people/worker-pc.jpg') }}" class="img-fluid rounded" alt="Студенты"></div>
            <div class="col-md-4"><img src="{{ asset('images/people/exam.webp') }}" class="img-fluid rounded" alt="Экзамен"></div>
            <div class="col-md-4"><img src="{{ asset('images/people/women-pc.jpg') }}" class="img-fluid rounded" alt="Обучение"></div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container text-center">
        <img src="{{ asset('images/people/certificate.png') }}" class="img-fluid mb-4" style="max-height: 400px;" alt="Сертификат">
        <h2 class="section-title">Получите документ установленного образца</h2>
        <p class="lead">По окончании обучения вы получите удостоверение или диплом о повышении квалификации.</p>
        @guest
            <a href="{{ route('register') }}" class="btn btn-primary-brand btn-lg">Начать обучение</a>
        @endguest
    </div>
</section>

@endsection