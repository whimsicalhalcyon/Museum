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
                </div>
            </div>

            <div class="col-md-9">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-semibold">Воспоминания</h4>
                </div>

                <div class="row g-4">
                    @foreach($memories->sortByDesc('created_at') as $memory)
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
                                            <div class="fw-semibold h6">{{$memory->title}}</div>
                                            <div class="text-muted small">{{$memory->date}}
                                            </div>
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn btn-light border-0 bg-white" data-bs-toggle="dropdown">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                @if($user->id == \Illuminate\Support\Facades\Auth::id())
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
                                    <div class="description d-flex text-sm mb-2">
                                        <span class="badge bg-light text-dark me-1">{{$memory->type}}</span>
                                        <span class="badge bg-light text-dark">{{$memory->mood}}</span>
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

@endsection
