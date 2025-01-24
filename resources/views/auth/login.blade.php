@extends('layouts.base')

@section('content')

<section class="w-100 p-4 d-flex justify-content-center pb-4">
    
    <form method="post" action=" {{ route('login.store') }} " style="width: 22rem;">
        @csrf
      
        <div class="form-outline" data-mdb-input-initialized="true">
            <input style="color: #0DCAF0" class="form-control mt-3" type="text" name="login" id="login" placeholder="Введите логин" >
            <input style="color: #0DCAF0" class="form-control mt-3" type="password" name="password" id="password" placeholder="Введите пароль" >
        </div>

        <div class="row">
            <div class="col-12">
                <button type="submit" name="btn_login" value="btn_login" class="btn btn-outline-info w-100 mt-3">Войти</button>
            </div>                     
        </div> 

        <div class="row mt-3">
            <div class="col-12">
                <a href="{{ route('register') }}" class="w-100">
                    <button type="button" name="login" value="login"class="btn btn-outline-info w-100">Зарегестрироваться</button>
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