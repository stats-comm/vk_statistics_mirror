@extends('layouts.base')

@section('content')
    <section class="row d-flex flex-column justify-content-center align-items-center min-vh-100 p-4">

        <nav style="width: 22rem;" style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('lending') }}">lending</a></li>
                <li class="breadcrumb-item"><a href="{{ route('wellcome') }}">wellcome</a></li>
                <li class="breadcrumb-item active" aria-current="page">login</li>
            </ol>
        </nav>

        <form method="post" action=" {{ route('login.store') }} " style="width: 22rem;">
            @csrf

            <div class="form-outline" data-mdb-input-initialized="true">
                <input class="form-control mt-3" type="text" name="login" id="login" placeholder="логин-почта">
                <input class="form-control mt-3" type="password" name="password" id="password" placeholder="пароль">
            </div>

            <div class="col-12 mt-3">
                <button type="submit" name="btn_login" value="btn_login"
                    class="btn btn-outline-info w-100 mt-3">войти</button>
            </div>

            <div class="col-12 mt-3">
                <a href="{{ route('password.request') }}" class="w-100">
                    <button type="button" name="password_request" value="password_request"
                        class="btn btn-outline-info w-100">восстановить пароль</button>
                </a>
            </div>
        </form>



    </section>


    <section class="w-100 p-4 d-flex justify-content-center">
        <!-- Уведомления -->
        @include('layouts.notifications.errors')
        @include('layouts.notifications.messages')
    </section>
@endsection
