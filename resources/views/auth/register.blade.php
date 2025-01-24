@extends('layouts.base')

@section('content')

<section class="w-100 p-4 d-flex justify-content-center pb-4">
    <form method="post" action="{{ route('register.store') }}" style="width: 22rem;">
        @csrf
      
        <div class="form-outline" data-mdb-input-initialized="true">
            <input style="color: #0DCAF0" class="form-control mt-3" type="text" name="email" id="email" placeholder="Введите почту" >
            <input style="color: #0DCAF0" class="form-control mt-3" type="text" name="vk_access_token" id="token" placeholder="Введите токен" >
            <span class="fw-light">Для получения токена подтвердите доступ по <a href="https://oauth.vk.com/authorize?client_id=51444563&display=page&redirect_uri=https://oauth.vk.com/blank.html&scope=wall,users,groups,offline&response_type=token&v=5.131" target="_blank">ссылке</a> и скопируйте результат поисковой строки в поле выше</span>
            <input style="color: #0DCAF0" class="form-control mt-3" type="password" name="password" id="password" placeholder="Введите пароль" >
            <input style="color: #0DCAF0" class="form-control mt-3" type="password" name="password_confirmation" id="password_confirmation" placeholder="Повторите пароль" >
        </div>

        <div class="row">
            <div class="col-12">
                <button type="submit" name="register" value="register" class="btn btn-outline-info w-100 mt-3 mb-3">Зарегестрироваться</button>        
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <a href="{{ route('login') }}" class="w-100"> 
                    <button type="button" name="register" value="register" class="btn btn-outline-info w-100">Назад</button>
                </a>    
            </div>
        </div>
    
    </form>

    
</section>

<section class="w-100 p-4 d-flex justify-content-center">
    <div class="w-50 text-left">

        @if ( isset($errors) && $errors->any() ) 
                <div class="col-sm-12 alert alert-danger mt-3">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
        @endif

        @if ( session('message') )
            @if ( session('status') ) 
                <div class="col-sm-12 alert custom-alert-info mt-3">
                    {{ session('message') }}
                </div>
            @else 
                <div class="col-sm-12 alert  alert-danger mt-3">
                    {{ session('message') }}
                </div>
            @endif
        @endif
    </div>
</section>
@endsection