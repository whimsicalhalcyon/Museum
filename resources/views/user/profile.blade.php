@extends('layout.app')
@section('title', 'Профиль')

@section('content')
    <div class="container py-4">
        <div class="row mx-auto">
            <div class="col-md-3">
                <div class="card shadow-sm border-0 p-4 mb-4">

                    <div class="text-center mb-3">
                        <img src="{{$user->img ?? '/default-avatar.png'}}"
                             class="rounded-circle img-fluid shadow-sm"
                             style="width: 160px; height: 160px; object-fit: cover;">
                    </div>

                    <div class="d-flex justify-content-center align-items-center mb-3">
                        <h5 class="me-2 mb-0">{{$user->login}}</h5>
                    </div>

                    <div class="d-flex justify-content-around mb-3">
                        <div class="text-center">
                            <span class="fw-bold">{{count($memories)}}</span><br>
                            <span class="text-muted small">воспоминаний</span>
                        </div>
                    </div>

                    <div class="text-muted fs-6" style="white-space: pre-line; font-size: .9rem!important;">
                        {{$user->biography}}
                    </div>
                    <button class="btn btn-primary bi bi-pen border-0"
                            data-bs-toggle="modal"
                            data-bs-target="#editProfile{{$user->id}}"> Редактировать профиль
                    </button>
                </div>
            </div>

            <div class="col-md-9">
                <button class="btn btn-primary mb-4"
                        data-bs-toggle="collapse"
                        href="#addMemory"
                        role="button">
                    <i class="bi bi-plus-lg me-2"></i>Добавить воспоминание
                </button>
                <div class="collapse mb-4" id="addMemory">
                    <form action="{{route('user.exhibit.store')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('post')
                        <div class="card border-0 shadow-sm p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Название</label>
                                    <input type="text" class="form-control" name="title">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Дата</label>
                                    <input type="date" class="form-control" name="date">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Категория</label>
                                    <select class="form-select" name="type">
                                        <option disabled selected>Выберите</option>
                                        <option value="event">Событие</option>
                                        <option value="place">Место</option>
                                        <option value="smell">Запах</option>
                                        <option value="sound">Звук</option>
                                        <option value="object">Предмет</option>
                                        <option value="feel">Ощущение</option>
                                        <option value="random">Случайность</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Настроение</label>
                                    <select class="form-select" name="mood">
                                        <option disabled selected>Выберите</option>
                                        <option value="warm">Теплое</option>
                                        <option value="stranger">Странное</option>
                                        <option value="disturbing">Тревожное</option>
                                        <option value="important">Важное</option>
                                        <option value="funny">Смешное</option>
                                        <option value="random">Случайность</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">История</label>
                                    <textarea class="form-control" rows="3" name="story"></textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label d-block mb-2">Картинка</label>
                                    <div class="mb-3">
                                        <input class="form-control form-control-sm mb-2" type="file" name="images[]">
                                        <input class="form-control form-control-sm mb-2" type="file" name="images[]">
                                        <input class="form-control form-control-sm mb-2" type="file" name="images[]">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label d-block mb-2">Музыка</label>
                                    <input class="form-control form-control-sm" id="formFileSm" type="file"
                                           name="sound">
                                </div>
                            </div>

                            <button class="btn btn-primary mt-3 w-25">Добавить</button>
                        </div>
                    </form>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-semibold">Воспоминания</h4>
                </div>

                <div class="row g-4">
                    @foreach($memories->sortByDesc('created_at') as $memory)
                        @if($memory->published !== 0)

                            <div class="col-12 col-md-6 mb-4">
                                <div class="card border-0 shadow-sm overflow-hidden h-100">
                                    @if($memory->images->count())
                                        <div id="carousel{{ $memory->id }}" class="carousel slide" data-bs-ride="carousel">
                                            <div class="carousel-inner">
                                                @foreach($memory->images as $key => $image)
                                                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                                        <img src="{{ asset('/storage/' . $image->url) }}"
                                                             class="d-block w-100"
                                                             style="height: 400px; object-fit: cover;">
                                                    </div>
                                                @endforeach
                                            </div>
                                            @if($memory->images->count() > 1)
                                                <button class="carousel-control-prev" type="button"
                                                        data-bs-target="#carousel{{ $memory->id }}" data-bs-slide="prev">
                                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Предыдущий</span>
                                                </button>

                                                <button class="carousel-control-next" type="button"
                                                        data-bs-target="#carousel{{ $memory->id }}" data-bs-slide="next">
                                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Следующий</span>
                                                </button>

                                            @endif
                                        </div>
                                    @endif

                                    <div class="px-4 py-2">
                                        <div class="title d-flex justify-content-between">
                                            <div class="name">
                                                <div class="fw-semibold h5 mb-3">{{$memory->title}}</div>
                                                <div class="text-muted small">
                                                    @if($memory->date)
                                                        <div class="icon">
                                                            <i class="bi bi-calendar"></i>
                                                            {{ $memory->date }}
                                                        </div>
                                                    @else
                                                        <div class="icon d-flex mb-2">
                                                            <i class="bi bi-calendar me-2"></i>
                                                            <span>Нет даты</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="dropdown">
                                                <button class="btn btn-light border-0 bg-white" data-bs-toggle="dropdown">
                                                    <i class="bi bi-three-dots-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    @if($memory->user->id == \Illuminate\Support\Facades\Auth::id())
                                                        <li>
                                                            <button class="dropdown-item" data-bs-toggle="modal"
                                                                    data-bs-target="#editExhibit{{$memory->id}}">Изменить
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <button class="dropdown-item" data-bs-toggle="modal"
                                                                    data-bs-target="#addTag{{$memory->id}}">Добавить теги
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <form
                                                                action="{{route('user.exhibit.destroy', ['exhibit'=>$memory])}}"
                                                                method="post">
                                                                @csrf
                                                                @method('delete')
                                                                <button class="dropdown-item">Удалить</button>
                                                            </form>
                                                        </li>
                                                    @endif
                                                    <li>
                                                        <button class="dropdown-item" data-bs-toggle="modal"
                                                                data-bs-target="#writeReport{{$memory->id}}">Написать жалобу
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="description d-flex text-sm mb-2 mt-2">
                                            <span class="badge bg-light text-dark me-1">
                                                {{$memory->type == 'event' ? 'Событие': ''}}
                                                {{$memory->type == 'place' ? 'Место': ''}}
                                                {{$memory->type == 'smell' ? 'Запах': ''}}
                                                {{$memory->type == 'object' ? 'Предмет': ''}}
                                                {{$memory->type == 'fell' ? 'Ощущение': ''}}
                                                {{$memory->type == 'random' ? 'Случайность': ''}}
                                            </span>
                                            <span class="badge bg-light text-dark">
                                                {{$memory->mood == 'warm' ? 'Теплое': ''}}
                                                {{$memory->mood == 'stranger' ? 'Странное': ''}}
                                                {{$memory->mood == 'disturbing' ? 'Тревожное': ''}}
                                                {{$memory->mood == 'funny' ? 'Смешное': ''}}
                                                {{$memory->mood == 'important' ? 'Важное': ''}}
                                                {{$memory->mood == 'random' ? 'Случайное': ''}}
                                            </span>
                                        </div>
                                        <div class="tags">
                                            @foreach($memory->tags as $tag)
                                                <span class="text-primary">#{{$tag->title}}</span>
                                            @endforeach
                                        </div>
                                        @if($memory->story !== null)
                                            <div class="description mb-2">
                                                <a class="link link-primary text-decoration-none small"
                                                   data-bs-toggle="collapse" href="#viewDescription{{$memory->id}}"
                                                   role="button" aria-expanded="false" aria-controls="collapseExample">
                                                    Показать больше
                                                </a>
                                                <div class="collapse" id="viewDescription{{$memory->id}}">
                                                    <div class="card card-body border-0 p-0 h-25">
                                                        <p class="small">{{$memory->story}}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        @if($memory->sound)
                                            <audio controls class="col-12 mt-2" style="height: 40px;">
                                                <source src="{{ $memory->sound }}" type="audio/mpeg">
                                            </audio>
                                        @endif

                                        <div class="likes-comment d-flex align-items-center gap-3 mt-2">
                                            <div class="likes">
                                                <form action="{{ route('user.likes.update', ['memory' => $memory]) }}"
                                                      method="post" class="d-flex align-items-md-center">
                                                    @csrf
                                                    @method('put')
                                                    <input type="hidden" value="{{ $memory->id }}" name="exhibit_id">
                                                    <button type="submit"
                                                            class="btn btn-outline-danger border-0 d-flex align-items-center gap-2 p-2 rounded-3 bg-white">
                                                        <i class="bi bi-heart{{ \App\Models\Like::query()->where('exhibit_id', $memory->id) ? '-fill text-danger' : '' }} fs-5"></i>
                                                        <span class="fw-medium text-danger">{{\App\Models\Like::query()->where('exhibit_id', $memory->id)->count()}}</span>
                                                    </button>
                                                </form>
                                            </div>

                                            <div class="comments">
                                                <button
                                                    class="btn btn-primary border-0 d-flex align-items-center gap-2 p-2 rounded-3 bg-white"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#addComment{{ $memory->id }}"
                                                    aria-expanded="false"
                                                    aria-controls="addComment{{ $memory->id }}">
                                                    <i class="bi bi-chat-fill fs-5 text-primary"></i>
                                                    <span
                                                        class="fw-medium text-primary">{{\App\Models\Comment::query()->where('exhibit_id', $memory->id)->count()}}</span>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="collapse mt-2 mb-2" id="addComment{{$memory->id}}">
                                            <form action="{{route('user.comment.store')}}" method="post">
                                                @csrf
                                                @method('post')
                                                <div class="card card-body border-0 p-0">
                                                    <textarea type="text"
                                                              class="form-control @error('comment') is-invalid @enderror"
                                                              id="exampleFormControlInput1" name="comment"
                                                              placeholder="Напишите комментарий"></textarea>
                                                    <input type="hidden" name="exhibit_id" value="{{$memory->id}}">
                                                </div>
                                                <button class="btn btn-primary mt-2">Добавить комментарий</button>
                                            </form>
                                            @foreach($memory->comments as $comment)
                                                <div class="card card-body mt-2 py-2 px-3">
                                                    <div>{{ $comment->comment }}</div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="addTag{{$memory->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <form action="{{route('user.tag.store')}}" method="post">
                                            @csrf
                                            @method('post')
                                            <div class="modal-header border-0">
                                                <h1 class="modal-title fs-5" id="exampleModalLabel">Заголовок модального окна</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                                            </div>
                                            <div class="modal-body">
                                                <label for="tag" class="form-label">Добавить тег</label>
                                                <input type="text" class="form-control" name="title" id="tag">
                                                <input type="hidden" value="{{$memory->id}}" name="exhibit_id">
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="submit" class="btn btn-primary">Добавить</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @foreach($memories as $memory)
        <div class="modal fade" id="editExhibit{{$memory->id}}" tabindex="-1"
             aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Редактирование
                            поста</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Закрыть"></button>
                    </div>
                    <div class="modal-body">
                        <form
                            action="{{route('user.exhibit.update', ['exhibit'=>$memory])}}"
                            method="post">
                            @csrf
                            @method('put')
                            <div class="row">
                                <div class="img-sound col-6">
                                    <img src="{{$memory->img}}" class="img-fluid"
                                         style="height: 280px; object-fit: cover;">
                                    <div class="mb-3 mt-2">
                                        <label for="formFileSm" class="form-label">Загрузить
                                            картинку</label>
                                        <input class="form-control form-control-sm"
                                               id="formFileSm" type="file" name="img">
                                    </div>
                                    <audio controls class="w-100">
                                        <source src="{{ $memory->sound }}"
                                                type="audio/mpeg">
                                    </audio>

                                    <div class="mb-3 mt-2">
                                        <label for="formFileSm" class="form-label">Загрузить
                                            трек</label>
                                        <input class="form-control form-control-sm"
                                               id="formFileSm" type="file" name="sound">
                                    </div>
                                </div>
                                <div class="input__group col-6">
                                    <div class="mb-3">
                                        <label for="exampleFormControlInput1"
                                               class="form-label">Название</label>
                                        <input type="text"
                                               class="form-control @error('title') is-invalid @enderror"
                                               id="exampleFormControlInput1" name="title"
                                               value="{{$memory->title}}">
                                        @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="exampleFormControlInput1"
                                               class="form-label">Дата</label>
                                        <input type="date"
                                               class="form-control @error('date') is-invalid @enderror"
                                               id="exampleFormControlInput1" name="date"
                                               value="{{$memory->date}}">
                                        @error('date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="exampleFormControlInput1"
                                               class="form-label">История</label>
                                        <textarea type="text"
                                                  class="form-control @error('story') is-invalid @enderror"
                                                  id="exampleFormControlInput1"
                                                  name="story">{{$memory->story}}</textarea>
                                        @error('story')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="exampleFormControlInput1"
                                               class="form-label">Объект</label>
                                        <select class="form-select" name="type">
                                            <option disabled selected>Выберите</option>
                                            <option value="event"
                                                    @if($memory->type == 'event') selected @endif>
                                                Событие
                                            </option>
                                            <option value="smell"
                                                    @if($memory->type == 'smell') selected @endif>
                                                Запах
                                            </option>
                                            <option value="sound"
                                                    @if($memory->type == 'sound') selected @endif>
                                                Звук
                                            </option>
                                            <option value="object"
                                                    @if($memory->type == 'object') selected @endif>
                                                Предмет
                                            </option>
                                            <option value="feel"
                                                    @if($memory->type == 'feel') selected @endif>
                                                Ощущение
                                            </option>
                                            <option value="random"
                                                    @if($memory->type == 'random') selected @endif>
                                                Случайность
                                            </option>
                                        </select>
                                        @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="exampleFormControlInput1"
                                               class="form-label">Настроение</label>
                                        <select class="form-select" name="mood">
                                            <option disabled selected>Выберите</option>
                                            <option value="warm"
                                                    @if($memory->mood == 'warm') selected @endif>
                                                Теплое
                                            </option>
                                            <option value="stranger"
                                                    @if($memory->mood == 'stranger') selected @endif>
                                                Странное
                                            </option>
                                            <option value="disturbing"
                                                    @if($memory->mood == 'disturbing') selected @endif>
                                                Тревожное
                                            </option>
                                            <option value="important"
                                                    @if($memory->mood == 'important') selected @endif>
                                                Важное
                                            </option>
                                            <option value="funny"
                                                    @if($memory->mood == 'funny') selected @endif>
                                                Смешное
                                            </option>
                                            <option value="random"
                                                    @if($memory->mood == 'random') selected @endif>
                                                Случайность
                                            </option>
                                        </select>
                                        @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button class="btn btn-secondary" data-bs-dismiss="modal">
                                    Закрыть
                                </button>
                                <button type="submit" class="btn btn-primary">Сохранить
                                    изменения
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="writeReport{{$memory->id}}" tabindex="-1"
             aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Написать жалобу</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Закрыть"></button>
                    </div>
                    <div class="modal-body border-0">
                        <form action="{{route('user.report.store')}}" method="post">
                            @csrf
                            @method('post')
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">Описание</label>
                                <textarea type="text"
                                          class="form-control @error('description') is-invalid @enderror"
                                          id="exampleFormControlInput1"
                                          name="description"></textarea>
                                @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <input type="hidden" value="{{$memory->id}}" name="exhibit_id">
                            <button class="btn btn-purple" type="submit">Отправить</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <div class="modal fade" id="editProfile{{$user->id}}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">

                <div class="modal-header border-0">
                    <h5 class="modal-title">Редактировать профиль</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{route('user.profile.update', ['user'=>$user])}}"
                      method="post"
                      enctype="multipart/form-data">
                    @csrf
                    @method('put')

                    <div class="modal-body">
                        <div class="text-center mb-4">
                            <img src="{{$user->img ?? '/default-avatar.png'}}"
                                 class="rounded-circle"
                                 style="width: 140px; height: 140px; object-fit: cover; border:4px solid white">

                            <div class="mt-3">
                                <label class="btn btn-primary btn-sm">
                                    Загрузить новый
                                    <input type="file" name="img" class="d-none">
                                </label>
                            </div>

                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Фамилия</label>
                                <input type="text" class="form-control"
                                       name="surname" value="{{$user->surname}}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Имя</label>
                                <input type="text" class="form-control"
                                       name="name" value="{{$user->name}}">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Логин</label>
                                <input type="text" class="form-control"
                                       name="login" value="{{$user->login}}">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control"
                                       name="email" value="{{$user->email}}">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Биография</label>
                                <textarea class="form-control"
                                          rows="3"
                                          name="biography">{{$user->biography}}
                                </textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-primary">Сохранить</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


@endsection
