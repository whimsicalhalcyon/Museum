@extends('layout.app')
@section('title')
    Панель
@endsection
@section('content')
    <div class="row mb-4">
        <div class="col">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{route('courator.sorted')}}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-2">
                                <select class="form-select" name="type">
                                    <option selected>Все категории</option>
                                    <option value="event">Событие</option>
                                    <option value="place">Место</option>
                                    <option value="smell">Запах</option>
                                    <option value="sound">Звук</option>
                                    <option value="object">Предмет</option>
                                    <option value="feel">Ощущение</option>
                                    <option value="random">Случайность</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select class="form-select" name="mood">
                                    <option selected>Все настроения</option>
                                    <option value="warm">Теплое</option>
                                    <option value="stranger">Странное</option>
                                    <option value="disturbing">Тревожное</option>
                                    <option value="funny">Смешное</option>
                                    <option value="important">Важное</option>
                                    <option value="random">Случайное</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select class="form-select" name="user_id">
                                    <option selected>Все пользователи</option>
                                    @foreach($users as $user)
                                        <option value="{{$user->id}}">{{$user->login}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-primary w-100">Применить</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card-analyze">
        <div class="card border-0 shadow-sm mb-2">
            <div class="card-body">
                <p>Количество постов: <span>{{count($exhibits)}}</span></p>
            </div>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 g-4">
        @foreach($exhibits as $exhibit)
            <div class="col">
                <div class="card border-0 shadow-sm h-100">
                    <div id="carousel{{ $exhibit->id }}" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @foreach($exhibit->images as $key => $image)
                                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                    <img src="{{ asset('/storage/' . $image->url) }}"
                                         class="d-block w-100"
                                         style="height: 300px; object-fit: cover;">
                                </div>
                            @endforeach
                        </div>
                        @if($exhibit->images->count() > 1)
                            <button class="carousel-control-prev" type="button"
                                    data-bs-target="#carousel{{ $exhibit->id }}" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Предыдущий</span>
                            </button>

                            <button class="carousel-control-next" type="button"
                                    data-bs-target="#carousel{{ $exhibit->id }}" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Следующий</span>
                            </button>
                        @endif
                    </div>

                    <div class="card-body">
                        <div class="title d-flex justify-content-between">
                            <h5 class="card-title">{{$exhibit->title}}</h5>
                            <div class="dropdown">
                                <button class="btn btn-light border-0 bg-white p-0" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <form action="{{route('courator.exhibit.edit', ['exhibit'=>$exhibit])}}" method="post">
                                            @csrf
                                            @method('put')
                                            <button class="dropdown-item">
                                                @if($exhibit->published == 1)
                                                    <span>Скрыть</span>
                                                @else
                                                    <span>Опубликовать</span>
                                                @endif
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <form
                                            action="{{route('courator.exhibit.deleteCourator', ['exhibit'=>$exhibit])}}"
                                            method="post">
                                            @csrf
                                            @method('delete')
                                            <button class="dropdown-item">Удалить</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <p class="card-text">{{$exhibit->user->login}}</p>

                        <div class="mood-type d-flex">
                            <p class="card-text me-2">
                                <span class="badge bg-secondary opacity-50">
                                    {{$exhibit->type == 'event' ? 'Событие': ''}}
                                    {{$exhibit->type == 'place' ? 'Место': ''}}
                                    {{$exhibit->type == 'smell' ? 'Запах': ''}}
                                    {{$exhibit->type == 'object' ? 'Предмет': ''}}
                                    {{$exhibit->type == 'feel' ? 'Ощущение': ''}}
                                    {{$exhibit->type == 'random' ? 'Случайность': ''}}
                                </span>
                            </p>
                            <p class="card-text me-2">
                                <span class="badge bg-secondary opacity-50">
                                    {{$exhibit->mood == 'warm' ? 'Теплое': ''}}
                                    {{$exhibit->mood == 'stranger' ? 'Странное': ''}}
                                    {{$exhibit->mood == 'disturbing' ? 'Тревожное': ''}}
                                    {{$exhibit->mood == 'funny' ? 'Смешное': ''}}
                                    {{$exhibit->mood == 'important' ? 'Важное': ''}}
                                    {{$exhibit->mood == 'random' ? 'Случайное': ''}}
                                </span>
                            </p>
                        </div>
                        <p class="card-text">
                        <span class="badge bg-primary">
                            {{$exhibit->published == 1 ? 'Опубликован': ''}}
                            {{$exhibit->published == 0 ? 'Скрыт': ''}}
                        </span>
                        </p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
