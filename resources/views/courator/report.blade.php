@extends('layout.app')
@section('title')
    Главная
@endsection
@section('content')
    <div class="row">
        <h5>Жалобы пользователей</h5>
        <div class="col-md-12 mt-2">
            @foreach($reports as $report)
                <div class="card mb-3 border-0 shadow-sm">
                    <div class="card-body d-flex justify-content-between">
                        <div class="card-text">
                            <p class="report-cause">
                                <span>Причина:</span>
                                {{$report->description}}
                            </p>
                            <div class="username d-flex align-items-md-center">
                                <p class="me-2 text-secondary opacity-75 small">{{$report->user->login}}</p>
                                <p class="text-secondary opacity-75 small">{{$report->created_at->format('d.m.y')}}</p>
                            </div>
                            <a class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#viewPost{{$report->id}}">{{$report->exhibit->title}}</a>
                        </div>
                        <div class="btn-trash d-flex mt-2">
                            <form action="{{route('courator.report.delete', ['report'=>$report])}}" method="post">
                                @csrf
                                @method('delete')
                                <button class="btn btn-danger h-50"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="viewPost{{$report->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header border-0">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Пост</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                            </div>
                            <div class="modal-body">
                                <div class="">
                                    <div class="card border-0 shadow-sm overflow-hidden h-100">
                                        @if($report->exhibit->images->count())
                                            <div id="carousel{{$report->exhibit->id }}" class="carousel slide" data-bs-ride="carousel">
                                                <div class="carousel-inner">
                                                    @foreach($report->exhibit->images as $key => $image)
                                                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                                            <img src="{{ asset('/storage/' . $image->url) }}"
                                                                 class="d-block w-100"
                                                                 style="height: 400px; object-fit: cover;">
                                                        </div>
                                                    @endforeach
                                                </div>
                                                @if($report->exhibit->images->count() > 1)
                                                    <button class="carousel-control-prev" type="button"
                                                            data-bs-target="#carousel{{ $report->exhibit->id }}" data-bs-slide="prev">
                                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                        <span class="visually-hidden">Предыдущий</span>
                                                    </button>

                                                    <button class="carousel-control-next" type="button"
                                                            data-bs-target="#carousel{{ $report->exhibit->id }}" data-bs-slide="next">
                                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                        <span class="visually-hidden">Следующий</span>
                                                    </button>

                                                @endif
                                            </div>
                                        @endif

                                        <div class="px-4 py-2">
                                            <div class="title d-flex justify-content-between">
                                                <div class="name">
                                                    <div class="fw-semibold h5 mb-3">{{ $report->exhibit->title}}</div>
                                                    <div class="text-muted small">
                                                        @if( $report->exhibit->date)
                                                            <div class="icon">
                                                                <i class="bi bi-calendar"></i>
                                                                {{$report->exhibit->datee }}
                                                            </div>
                                                        @else
                                                            <div class="icon d-flex mb-2">
                                                                <i class="bi bi-calendar me-2"></i>
                                                                <span>Нет даты</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="description d-flex text-sm mb-2">
                                            <span class="badge bg-light text-dark me-1">
                                                {{$report->exhibit->type == 'event' ? 'Событие': ''}}
                                                {{$report->exhibit->type  == 'place' ? 'Место': ''}}
                                                {{$report->exhibit->type  == 'smell' ? 'Запах': ''}}
                                                {{$report->exhibit->type == 'object' ? 'Предмет': ''}}
                                                {{$report->exhibit->type  == 'fell' ? 'Ощущение': ''}}
                                                {{$report->exhibit->type == 'random' ? 'Случайность': ''}}
                                            </span>
                                                <span class="badge bg-light text-dark">
                                                {{$report->exhibit->mood  == 'warm' ? 'Теплое': ''}}
                                                    {{$report->exhibit->mood == 'stranger' ? 'Странное': ''}}
                                                    {{$report->exhibit->mood  == 'disturbing' ? 'Тревожное': ''}}
                                                    {{$report->exhibit->mood == 'funny' ? 'Смешное': ''}}
                                                    {{$report->exhibit->mood  == 'important' ? 'Важное': ''}}
                                                    {{$report->exhibit->mood == 'random' ? 'Случайное': ''}}
                                            </span>
                                            </div>
                                            @if($report->exhibit->story  !== null)
                                                <div class="description mb-2">
                                                    <a class="link link-primary text-decoration-none small"
                                                       data-bs-toggle="collapse" href="#viewDescription{{$report->exhibit->id }}"
                                                       role="button" aria-expanded="false" aria-controls="collapseExample">
                                                        Показать больше
                                                    </a>
                                                    <div class="collapse" id="viewDescription{{$report->exhibit->id}}">
                                                        <div class="card card-body border-0 p-0 h-25">
                                                            <p class="small">{{$report->exhibit->story }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            @if($report->exhibit->sound)
                                                <audio controls class="col-12 mt-2" style="height: 40px;">
                                                    <source src="{{$report->exhibit->sound }}" type="audio/mpeg">
                                                </audio>
                                            @endif
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
