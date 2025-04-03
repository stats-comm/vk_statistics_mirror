@extends('layouts.base')

@extends('layouts.navbar')

@section('title') Настройки @endsection

@section('nav_link') Настройки @endsection

@section('content')

<section class="row bg-light mt-4 pt-4 pb-2 rounded d-flex align-items-center">
    <div class="col-sm-6">
        <h5 style="text-align: left">Контактные данные</h5>
        @if (Auth::user()->email_verified_at == null) 
            <p style="color: #dc3545"> Подтвердите вашу электронную почту, указанную при регистрации</p>
        @else
            <p style="color: #28a745">Почта подтверждена!</p>
        @endif
    </div>

    <div class="col-sm-6" >
        <form method="post" action=" {{ route('verification.send') }} " style="min-width: 22rem; display: flex; align-items: center;">
            @csrf
            <input class="form-control" style="color: #0DCAF0; margin-right: 3%; max-width: 21rem;" type="email" name="email" id="email" placeholder="Адрес эл. почты" value="{{Auth::user()->email}}" >
            <button class="btn btn-outline-info w-100" type="submit" name="register" value="register">Отправить</button>        
        </form>
    </div>
</section>

<section class="row bg-light pb-4 rounded d-flex align-items-center">
    {{-- <span>Для получения токена подтвердите доступ по <a href="https://oauth.vk.com/authorize?client_id=51444563&display=page&redirect_uri=https://oauth.vk.com/blank.html&scope=wall,users,groups,offline&response_type=token&v=5.131" target="_blank">ссылке</a> и скопируйте результат поисковой строки в поле выше</span></span> --}}

    <div class="col-sm-6">
        @if (Auth::user()->vk_access_token == null) 
            <p style="color: #dc3545">Подключите свой профиль ВКонтакте, чтобы получить доступ к основным функциям системы. 
               Просто нажмите кнопку и следуйте инструкциям!</p>
            <p style="color: #dc3545">Либо можете вставить токен самостоятельно в поле ниже.</p>
        @else
            <p style="color: #28a745">ВКонтакте привязан!</p>
        @endif
        <p></p>
    </div>

    
    <div class="col-sm-6">
        <a style="margin-right: 3%; max-width: 22rem;" href="https://oauth.vk.com/authorize?client_id=52702289&display=page&redirect_uri=https://vkstatistics.ru/user/processing_info&scope=wall,users,groups,offline&response_type=token&v=5.199" target="_self">
            <button class="w-100 pt-2 pb-2 mb-2" style="background-color: #0077FF; border: none; border-radius: 5px; cursor: pointer;">    
                <img src="/imgs/vk_text_logo_white.png" alt="" class="my_vk_btn_auth">
            </button>
        </a>

        @if (Auth::user()->vk_access_token == null) 
            <form method="post" action=" {{ route('user.update_info') }} " style="min-width: 22rem; display: flex; align-items: center;">
                @csrf
                <input class="form-control" style="color: #0DCAF0; margin-right: 3%; max-width: 21rem;" type="text" name="access_token" id="access_token" placeholder="Вставьте токен">
                <button class="btn btn-outline-info w-100" type="submit" name="register" value="register">Подтвердить</button>        
            </form>
        @endif
    </div>


</section>


<section class="row bg-light mt-4 pt-4 pb-2 rounded ">
    
    <div class="col-sm-6">
        <h5 style="text-align: left">Смена пароля</h5>
        <p>Пароль должен содержать не менее 6 символов, не должен содержать символы пробела и другие спецсимволы, такие как: @, #, $, %, &, и др.</p>
    </div>

    <div class="col-sm-6">
        <form  method="post" action=" {{ route('user.upd_password') }} " style="min-width: 22rem;">
            @csrf
            {{-- @method('PUT') --}}
            <div class="form-outline" data-mdb-input-initialized="true">
                <input class="form-control"         style="color: #0DCAF0" type="password" name="password" id="password" placeholder="Введите новый пароль" >
                <input class="form-control mt-3"    style="color: #0DCAF0" class="form-control" type="password" name="password_confirmation" id="password_confirmation" placeholder="Повторите новый пароль" >
                
                <div class="col-12 mt-3">
                    <button class="btn btn-outline-info w-100" type="submit" name="register" value="register">Обновить</button>        
                </div>
            </div>

        </form>
    </div>

    @include('layouts.notifications.errors')
    @include('layouts.notifications.messages')
    @include('layouts.notifications.notification')

</section>

<section class="row bg-light mt-4 pt-4 pb-4 rounded d-flex align-items-center">

    <div class="col-sm-6">
        <h5 style="text-align: left">Удалить аккаунт</h5>
        <p>Вы действительно хотите удалить свой аккаунт? 
        <br>Это действие необратимо. Все связанные с аккаунтом данные будут потеряны.</p>
    </div>

    <div class="col-sm-6" >
        
        <form method="post" action="{{ route('user.delete', auth()->user()->id) }}" onsubmit="return confirmAction();">
            @csrf
            @method('DELETE')
                <div class="col-12">
                    <button class="btn btn-outline-danger w-100 " type="submit" name="delete_user" value="delete_user">Удалить учетную запись</button>        
                </div>
        </form>      
   
    </div>
    
    <script>
        function confirmAction() {
            return confirm("Вы уверены, что хотите выполнить это действие?");
        }
    </script>
</section>

@endsection

@extends('layouts.footer')
