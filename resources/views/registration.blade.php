@extends('layout.app')
@section('title')
    Регистрация
@endsection
@section('content')
    <div class="title d-flex align-items-md-center">
        <h1>Регистрация</h1>
    </div>

    <form action="{{route('reg')}}" method="post" enctype="multipart/form-data">
        @csrf
        @method('post')
        <div class="row">
            <div class="col-md-4">
                <div class="mb-3">
                    <img src="https://avatars.mds.yandex.net/i?id=18025267d7d94e6289d82fda9b36eea0_l-5256838-images-thumbs&n=13" class="rounded-pill me-2" style="height: 50px; width: 50px">
                    <label for="exampleFormControlInput1" class="form-label">Загрузите аватар</label>
                    <input type="file" class="form-control mt-2 @error('avatar') is-invalid @enderror" id="exampleFormControlInput1">
                    @error('avatar')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex">
                    <div class="mb-3 me-2">
                        <label for="exampleFormControlInput1" class="form-label">Фамилия</label>
                        <input type="text" class="form-control @error('surname') is-invalid @enderror" id="exampleFormControlInput1" name="surname">
                        @error('surname')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Имя</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="exampleFormControlInput1" name="name">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Логин</label>
                    <input type="text" class="form-control @error('login') is-invalid @enderror" id="exampleFormControlInput1" name="login">
                    @error('login')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlInput1" class="form-label">Почта</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="exampleFormControlInput1" name="email">
                    @error('email')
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
                <button class="btn btn-primary">Зарегистрироваться</button>
            </div>
        </div>
    </form>
@endsection
