@extends('layouts.base')

@section('content')
    <section class="w-100 p-4 d-flex justify-content-center pb-4">

        <form method="post" action=" {{ route('password.update') }} " style="width: 22rem;">
            @csrf

            <div class="form-outline" data-mdb-input-initialized="true">
                <input class="form-control mt-3" type="text" name="login" id="login" placeholder="логин-почта"
                    value="{{ $email }}" readonly>

                <input class="form-control mt-3" type="hidden" name="token" id="token" value="{{ $token }}">

                <input class="form-control mt-3" type="password" name="password" id="password"
                    placeholder="введите новый пароль">
                <input class="form-control mt-3" type="password" name="password_confirmation" id="password_confirmation"
                    placeholder="повторите новый пароль">
            </div>

            <div class="row">
                <div class="col-12">
                    <button type="submit" name="btn_login" value="btn_login"
                        class="btn btn-outline-info w-100 mt-3">сменить</button>
                </div>
            </div>
        </form>



    </section>


    <section class="w-100 p-4 d-flex justify-content-center">
        <div class="w-50 text-left">

            <!-- Уведомления -->
            @include('layouts.notifications.errors')
            @include('layouts.notifications.messages')
        </div>
    </section>
@endsection
