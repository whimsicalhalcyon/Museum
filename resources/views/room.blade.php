@extends('layout.app')
@section('title')
    Комната воспоминаний
@endsection
@section('content')
    <div class="row">
        @foreach($memories->sortByDesc('created_at') as $memory)
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
                <div class="card border-0 shadow-sm h-100
                  {{$memory->mood == 'warm' ? 'bg-warning bg-opacity-10' : ''}}
                    {{$memory->mood == 'stranger' ? 'bg-secondary bg-opacity-10' : ''}}
                    {{$memory->mood == 'disturbing' ? 'bg-info bg-opacity-10' : ''}}
                    {{$memory->mood == 'important' ? 'bg-primary bg-opacity-10' : ''}}
                    {{$memory->mood == 'funny' ? 'bg-success bg-opacity-10' : ''}}
                    {{$memory->mood == 'random' ? 'bg-light' : ''}}">
                <div class="card-header bg-white border-0 py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="mb-0 fw-semibold small text-truncate">{{$memory->user->login}}</p>
                        <div class="dropdown">
                            <button class="bg-white btn btn-light border-0 btn-sm p-0" data-bs-toggle="dropdown">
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
                                        <form action="{{route('user.exhibit.destroy', ['exhibit'=>$memory])}}"
                                              method="post">
                                            @csrf
                                            @method('delete')
                                            <button class="dropdown-item">Удалить</button>
                                        </form>
                                    </li>
                                @endif
                                <li><a class="dropdown-item" href="{{route('user.report')}}" data-bs-toggle="modal" data-bs-target="#writeReport{{$memory->id}}">Написать жалобу</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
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

                <div class="card-body d-flex flex-column">
                    <div class="">
                        <div class="title d-flex justify-content-between">
                            <div class="name">
                                <div class="fw-semibold h5">{{$memory->title}}</div>
                                <div class="text-muted small">
                                    {{ $memory->date }}
                                </div>
                            </div>
                        </div>
                        <div class="description d-flex text-sm mb-2">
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
                        @if($memory->story !== null)
                            <div class="description">
                                <a class="link link-primary small text-decoration-none" data-bs-toggle="collapse"
                                   href="#viewDescription{{$memory->id}}" role="button" aria-expanded="false"
                                   aria-controls="collapseExample">
                                    Показать больше
                                </a>
                                <div class="collapse" id="viewDescription{{$memory->id}}">
                                    <div class="card card-body border-0 p-0 bg-transparent">
                                        <p class="">{{$memory->story}}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if($memory->sound)
                            <audio controls class="col-12 mt-2 bg-transparent">
                                <source src="{{ $memory->sound }}" type="audio/mpeg" class="bg-transparent">
                            </audio>
                        @else
                            <span></span>
                        @endif

                        <div class="likes-comment d-flex align-items-md-center">
                            <div class="likes">
                                <button type="submit"
                                        class="btn btn-outline-danger bg-transparent border-0 d-flex align-items-center gap-2 p-2 rounded-3 bg-white">
                                    <i class="bi bi-heart{{ \App\Models\Like::query()->where('exhibit_id', $memory->id) ? '-fill text-danger' : '' }} fs-5"></i>
                                    <span class="fw-medium text-danger">{{\App\Models\Like::query()->where('exhibit_id', $memory->id)->count()}}</span>
                                </button>
                            </div>
                            <div class="comment">
                                <button class="btn btn-primary border-0 bg-transparent d-flex align-items-center gap-2 p-2 rounded-3 bg-white"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#addComment{{ $memory->id }}"
                                        aria-expanded="false"
                                        aria-controls="addComment{{ $memory->id }}">
                                    <i class="bi bi-chat-fill fs-5 text-primary"></i>
                                    <span class="fw-medium text-primary">{{\App\Models\Comment::query()->where('exhibit_id', $memory->id)->count()}}</span>
                                </button>
                            </div>
                        </div>

                        <div class="collapse mt-2 mb-2" id="addComment{{$memory->id}}">
                            <form action="{{route('user.comment.store')}}" method="post">
                                @csrf
                                @method('post')
                                <div class="card card-body border-0 p-0">
                                    <textarea type="text" class="form-control @error('comment') is-invalid @enderror"
                                              id="exampleFormControlInput1" name="comment"
                                              placeholder="Напишите комментарий"></textarea>
                                    <input type="hidden" name="exhibit_id" value="{{$memory->id}}">
                                </div>
                                <button class="btn btn-primary mt-2">Добавить комментарий</button>
                            </form>
                            @foreach($memory->comments as $comment)
                                <div class="card card-body mt-2 py-3 px-3">
                                    <div class="d-flex">
                                        <p class="title fw-bold mb-0">{{$comment->user->login}}: </p>
                                        <p class="mb-0">{{$comment->comment}}</p>
                                    </div>
                                </div>
                            @endforeach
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
                                    <button class="btn btn-primary" type="submit">Отправить</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
    </div>
    @endforeach
    </div>
@endsection
