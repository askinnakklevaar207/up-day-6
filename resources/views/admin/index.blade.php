@extends('layouts.app')
@section('title', 'Админ-панель')
@section('content')
<div class="container py-5">
    <h1 class="mb-4">Панель администратора</h1>

    <div class="card p-4">
        <h3 class="mb-3">Все заявки</h3>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th><th>Пользователь</th><th>Курс</th>
                    <th>Дата старта</th><th>Оплата</th><th>Статус</th><th>Действие</th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $a)
                <tr>
                    <td>{{ $a->id }}</td>
                    <td>{{ $a->user->fio }}<br><small class="text-muted">{{ $a->user->login }}</small></td>
                    <td>{{ $a->course->title }}</td>
                    <td>{{ $a->start_date->format('d.m.Y') }}</td>
                    <td>{{ $a->payment_method }}</td>
                    <td>
                        <span class="badge
                            @if($a->status === 'new') badge-new
                            @elseif($a->status === 'in_progress') badge-progress
                            @else badge-completed @endif">
                            {{ $a->status }}
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.application.update', $a) }}" class="d-flex gap-1">
                            @csrf @method('PATCH')
                            <select name="status" class="form-select form-select-sm" style="width:auto">
                                <option {{ $a->status === 'new' ? 'selected' : '' }}>Новая</option>
                                <option {{ $a->status === 'in_progress' ? 'selected' : '' }}>Идет обучение</option>
                                <option {{ $a->status === 'finished' ? 'selected' : '' }}>Обучение завершено</option>
                            </select>
                            <button class="btn btn-sm btn-primary-brand">Сохранить</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection