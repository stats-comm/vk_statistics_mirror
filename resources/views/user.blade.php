@extends('layouts.base')

@extends('layouts.navbar')

@section('title') Настройки @endsection

@section('nav_link') Настройки @endsection

@section('content')

    
<section class="w-100 p-4 d-flex flex-column  align-items-center pb-4">

        {{-- <span>Для получения токена подтвердите доступ по <a href="https://oauth.vk.com/authorize?client_id=51444563&display=page&redirect_uri=https://oauth.vk.com/blank.html&scope=wall,users,groups,offline&response_type=token&v=5.131" target="_blank">ссылке</a> и скопируйте результат поисковой строки в поле выше</span></span> --}}
        {{-- <a class="btn btn-info" href="https://oauth.vk.com/authorize?client_id=52702289&display=page&redirect_uri=https://vkstatistics.ru/user/processing_info&scope=wall,users,groups,offline&response_type=token&v=5.199" target="_blank"></a> --}}

    <div style="width: 22rem;">
        <script src="https://unpkg.com/@vkid/sdk@<3.0.0/dist-sdk/umd/index.js"></script>
        <script type="text/javascript">
            if ('VKIDSDK' in window) {
                const VKID = window.VKIDSDK;
          
                VKID.Config.init({
                  app: 52702289,
                  redirectUrl: 'https://vkstatistics.ru/user/processing_info',
                  responseMode: VKID.ConfigResponseMode.Callback,
                  source: VKID.ConfigSource.LOWCODE,
                  scope: 'wall,users,groups,offline', // Заполните нужными доступами по необходимости
                });
          
                const oneTap = new VKID.OneTap();
          
                oneTap.render({
                  container: document.currentScript.parentElement,
                  showAlternativeLogin: true,
                  styles: {
                    height: 36
                  }
                })
                .on(VKID.WidgetEvents.ERROR, vkidOnError)
                .on(VKID.OneTapInternalEvents.LOGIN_SUCCESS, function (payload) {
                  const code = payload.code;
                  const deviceId = payload.device_id;
          
                  VKID.Auth.exchangeCode(code, deviceId)
                    .then(vkidOnSuccess)
                    .catch(vkidOnError);
                });
              
                function vkidOnSuccess(data) {
                  // Обработка полученного результата
                }
              
                function vkidOnError(error) {
                  // Обработка ошибки
                }
              }
        </script>
    </div>

    <div style="width: 22rem;">
        <script src="https://unpkg.com/@vkid/sdk@<3.0.0/dist-sdk/umd/index.js"></script>
        
        <script type="text/javascript"> 
            if ('VKIDSDK' in window) { 
                const VKID = window.VKIDSDK; 
                VKID.Config.init({ 
                    app: 52702289, 
                    redirectUrl: 'https://vkstatistics.ru/user/processing_info', 
                    responseMode: VKID.ConfigResponseMode.Callback, 
                    source: VKID.ConfigSource.LOWCODE, 
                    scope: 'wall,users,groups,offline', // Заполните нужными доступами по необходимости 
                }); 
                
                const oneTap = new VKID.OneTap(); 
                oneTap.render({ 
                    container: document.currentScript.parentElement, 
                    showAlternativeLogin: true, 
                    styles: { height: 36 } 
                }) 
                .on(VKID.WidgetEvents.ERROR, vkidOnError) 
                .on(VKID.OneTapInternalEvents.LOGIN_SUCCESS, 
                function (payload) { 
                    const code = payload.code; 
                    const deviceId = payload.device_id; 
                    VKID.Auth.exchangeCode(code, deviceId) 
                    .then(vkidOnSuccess) .catch(vkidOnError); 
                }); 
                
                function vkidOnSuccess(data) { 
                    const { access_token, expires_in, user_id } = data;  
                    
                    console.log("Токен доступа:", access_token); 
                    console.log("Время жизни токена:", expires_in); 
                    console.log("ID пользователя:", user_id); 
                } 
                
                function vkidOnError(error) { 
                    console.error("Произошла ошибка:", error); 
                } 
            } 
        </script>
    </div>


    <form method="post" action=" {{ route('user.upd_password') }} " style="width: 22rem;">
        @csrf
        {{-- @method('PUT') --}}

        <h4 style="text-align: center">Смена пароля</h4>

        <div class="form-outline" data-mdb-input-initialized="true">
            <input style="color: #0DCAF0" class="form-control mt-3" type="password" name="password" id="password" placeholder="Введите новый пароль" >
            <input style="color: #0DCAF0" class="form-control mt-3" type="password" name="password_confirmation" id="password_confirmation" placeholder="Повторите новый пароль" >
        </div>

        <div class="row">
            <div class="col-12">
                <button type="submit" name="register" value="register" class="btn btn-outline-info w-100 mt-3 mb-3">Обновить</button>        
            </div>
        </div>
    </form>

    <form method="post" action="{{ route('user.delete', auth()->user()->id) }}" style="width: 22rem;" onsubmit="return confirmAction();">
        @csrf
        @method('DELETE')
        <div class="row">
            <div class="col-12">
                <button type="submit" name="delete_user" value="delete_user" class="btn btn-outline-danger w-100 mt-3 mb-3">Удалить учетную запись</button>        
            </div>
        </div>
    </form>
    <script>
        function confirmAction() {
            return confirm("Вы уверены, что хотите выполнить это действие?");
        }
    </script>
    
</section>

<section class="w-100 p-4 pt-0 d-flex justify-content-center">
    <div class="w-50 text-left">

        @if ( isset($errors) && $errors->any() ) 
                <div class="col-sm-12 alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
        @endif

        @if ( session('message') )
            @if ( session('status') ) 
                <div class="col-sm-12 alert custom-alert-info">
                    {{ session('message') }}
                </div>
            @else 
                <div class="col-sm-12 alert  alert-danger">
                    {{ session('message') }}
                </div>
            @endif
        @endif
        @if ($notifications->isNotEmpty())
        <div class="alert custom-alert-info mt-3">
            @foreach ($notifications as $notification)
                <p>{{ $notification->data['message'] }}</p> 
            @endforeach
        </div>
        @endif 
    </div>
</section>

@endsection

@extends('layouts.footer')
