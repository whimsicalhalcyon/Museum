@extends('layout.app')
@section('title')
    Авторизация
@endsection
@section('content')
    <div class="title d-flex align-items-md-center">
        <h1>Авторизация</h1>
    </div>

    <form action="{{route('auth')}}" method="post">
        @csrf
        @method('post')
        <div class="row">
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Логин</label>
                    <input type="text" class="form-control @error('login') is-invalid @enderror" id="exampleFormControlInput1" name="login">
                    @error('login')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Пароль</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="exampleFormControlInput1" name="password">
                    @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button class="btn btn-primary">Войти</button>
            </div>
        </div>
    </form>
@endsection
