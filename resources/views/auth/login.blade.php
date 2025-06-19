@extends('layouts.base')

@section('content')

<section class="w-100 p-4 d-flex justify-content-center pb-4">
    
    <form method="post" action=" {{ route('login.store') }} " style="width: 22rem;">
        @csrf
      
        <div class="form-outline" data-mdb-input-initialized="true">
            <input class="form-control mt-3" type="text" name="login" id="login" placeholder="логин-почта" >
            <input class="form-control mt-3" type="password" name="password" id="password" placeholder="пароль" >
        </div>

        <div class="row">
            <div class="col-12">
                <button type="submit" name="btn_login" value="btn_login" class="btn btn-outline-info w-100 mt-3">войти</button>
            </div>                     
        </div> 
        
        <div class="row mt-3">
            <div class="col-12">
                <a href="{{ route('password.request') }}" class="w-100">
                    <button type="button" name="password_request" value="password_request" class="btn btn-outline-info w-100">восстановить пароль</button>
                </a>
            </div>    
        </div>
        
        <div class="row mt-3">
            <div class="col-12">
                <a href="{{ route('register') }}" class="w-100">
                    <button type="button" name="login" value="login"class="btn btn-outline-info w-100">зарегестрироваться</button>
                </a>
            </div>    
        </div>
    </form>



</section>    


<section class="w-100 p-4 d-flex justify-content-center">
    <!-- Уведомления -->
    @include('layouts.notifications.errors')
    @include('layouts.notifications.messages')
</section>

@endsection