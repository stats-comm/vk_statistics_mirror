@extends('layouts.base')

@section('content')

<section class="w-100 p-4 d-flex justify-content-center pb-4">
    
    <form method="post" action=" {{ route('password.email') }} " style="width: 22rem;">
        @csrf
      
        <div class="form-outline" data-mdb-input-initialized="true">
            <input class="form-control mt-3" type="text" name="login" id="login" placeholder="логин-почта" >
        </div>

        <div class="row">
            <div class="col-12">
                <button type="submit" name="btn_login" value="btn_login" class="btn btn-outline-info w-100 mt-3">отправить</button>
            </div>                     
        </div>
        
        <div class="row mt-3">
            <div class="col-12">
                <a href="{{ route('login') }}" class="w-100"> 
                    <button type="button" name="register" value="register" class="btn btn-outline-info w-100">назад</button>
                </a>    
            </div>
        </div> 
    </form>



</section>    

    <!-- Уведомления -->
    @include('layouts.notifications.errors')
    @include('layouts.notifications.messages')

@endsection