@extends('layout.app')
@section('title')
    Главная
@endsection
@section('content')
    <div class="title">
        <h4>Пользователи</h4>
    </div>
    <div class="container-fluid">

        <div class="row mb-4">
            <div class="col">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0">Всего пользователей: {{count($users)}}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row g-3">
                            <form action="{{route('admin.sorted')}}" class="d-flex">
                                @csrf
                                <div class="col-md-3 me-2">
                                    <select class="form-select" name="role">
                                        <option selected value="0">Все роли</option>
                                        <option value="admin">Администратор</option>
                                        <option value="courator">Модератор</option>
                                        <option value="user">Пользователь</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-outline-primary w-100" type="submit">
                                        <i class="bi bi-funnel me-1"></i>Применить
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="card-title mb-0 fw-semibold">Список пользователей</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Пользователь</th>
                                    <th>Email</th>
                                    <th>Роль</th>
                                    <th>Дата регистрации</th>
                                    <th class="">Действия</th>
                                </tr>
                                </thead>
                                <tbody class="border-top-0">
                                @foreach($users as $user)
                                    <tr class="">
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <img src="{{$user->img}}" style="width: 40px; height: 40px;" class="rounded-circle">
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{$user->surname}} {{$user->name}}</div>
                                                    <small class="text-muted">{{$user->login}}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{$user->email}}</td>
                                        <td>
                                            <span class="badge bg-primary">
                                                {{$user->role == 'user' ? 'Пользователь': ''}}
                                                {{$user->role == 'admin' ? 'Администратор': ''}}
                                                {{$user->role == 'courator' ? 'Куратор': ''}}
                                            </span>
                                        </td>
                                        <td>{{$user->created_at->format('d.m.y')}}</td>
                                        <td>
                                            <form class="status-minimal-form col-9" action="{{route('admin.user.role', ['user'=>$user])}}" method="post">
                                                @csrf
                                                @method('put')
                                                <div class="input-group input-group-sm">
                                                    <select class="form-select" name="role">
                                                        <option value="user" @if($user->role == 'user') selected @endif >Пользователь</option>
                                                        <option value="admin" @if($user->role == 'admin') selected @endif>Администратор</option>
                                                        <option value="courator" @if($user->role == 'courator') selected @endif>Куратор</option>
                                                    </select>
                                                    <button class="btn btn-primary" type="submit" title="Сохранить">
                                                        Сохранить
                                                    </button>
                                                </div>
                                            </form>
                                            <form class="status-minimal-form col-9 mt-2" action="{{route('admin.user.activate', ['user'=>$user])}}" method="post">
                                                @csrf
                                                @method('put')
                                                <div class="input-group input-group-sm">
                                                    <select class="form-select" name="active">
                                                        <option value="1" @if($user->active == '1') selected @endif >Активный</option>
                                                        <option value="0" @if($user->active == '0') selected @endif>Заблокирован</option>
                                                    </select>
                                                    <button class="btn btn-primary" type="submit" title="Сохранить">
                                                        Сохранить
                                                    </button>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection
