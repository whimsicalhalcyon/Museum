<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container">
        <a class="navbar-brand link-primary" href="{{route('welcome')}}">Museum</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse d-flex justify-content-between" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link link-dark" href="{{route('chronometer')}}">
                        <i class="bi bi-calendar"></i>
                        <span>Хронолет</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link link-dark" href="{{route('room')}}">
                        <i class="bi bi-door-closed"></i>
                       <span>Комната воспоминаний</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link link-dark" href="{{route('chest')}}">
                        <i class="bi bi-safe"></i>
                        <span>Сундук памяти</span>
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav">
                @guest()
                    <li class="nav-item">
                        <a class="nav-link active link-dark" aria-current="page" href="{{route('authorization')}}">Авторизация</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link link-primary" href="{{route('registration')}}">Регистрация</a>
                    </li>
                @endguest
                @auth()
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle link-dark" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{\Illuminate\Support\Facades\Auth::user()->login}}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{route('user.profile')}}">Профиль</a></li>
                            @if( auth()->user()->role == 'admin' || auth()->user()->role =='courator' )
                                <li><a class="dropdown-item" href="{{route('panel')}}">Панель</a></li>
                                <li><a class="dropdown-item" href="{{route('courator.report')}}">Жалобы</a></li>
                            @endif
                            @if(\Illuminate\Support\Facades\Auth::user()->role === 'admin')
                                <li><a class="dropdown-item" href="{{route('admin.index')}}">Пользователи</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item link-primary" href="{{route('logout')}}"><i class="bi bi-box-arrow-right me-2"></i>Выйти</a></li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
