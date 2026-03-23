@extends('layouts.base')

@section('content')




    {{-- <section class="row d-flex flex-column justify-content-center align-items-center min-vh-100 p-4">
        <div class="d-flex flex-wrap justify-content-around gap-3">

            <article class="col-sm-5 m-2 text-center" style="width: 30rem;">
                <h3>free</h3>
                <ul class="list-unstyled">
                    <li>3 группы </li>
                    <li>14 дней охвата</li>
                    <li>4 автономных обновлений</li>
                    <li></li>
                </ul>
            </article>

            <article class="col-sm-5 m-2 text-center" style="width: 30rem;">
                <h3>basic</h3>
                <ul class="list-unstyled">
                    <li>5 групп</li>
                    <li>30 дней охвата</li>
                    <li>6 автономных обновлений</li>
                    <li></li>
                </ul>
            </article>

            <article class="col-sm-5 m-2 text-center" style="width: 30rem;">
                <h3>PRO</h3>
                <ul class="list-unstyled">
                    <li>13 групп</li>
                    <li>90 дней охвата</li>
                    <li>12 автономных обновлений</li>
                    <li></li>
                </ul>
            </article>
        </div>
    </section> --}}



    <section class="row d-flex flex-column justify-content-center align-items-center min-vh-100 p-4">
        <form method="post" action="{{ route('register.store') }}" style="width: 22rem;">
            @csrf

            <div class="form-outline" data-mdb-input-initialized="true">
                <input class="form-control mt-3" type="text" name="login" id="login" placeholder="логин-почта">
                {{-- <select class="form-control  mt-3" name="rate" aria-label="Default select example">
                    <option value="3" selected>free</option>
                    <option value="4">basic</option>
                    <option value="5">pro</option>
                </select> --}}
                <input class="form-control mt-3" type="password" name="password" id="password" placeholder="пароль">
                <input class="form-control mt-3" type="password" name="password_confirmation" id="password_confirmation"
                    placeholder="пароль повторно">
                
                
                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                    <label class="form-check-label" for="flexCheckDefault">
                        Я принимаю условия публичной оферты и согласен на обработку персональных данных
                    </label>
                </div>
                <div class="mt-3">
                    <a href="{{ route('PublicOfferta') }}">публичная оферта (оказание услуг)</a><br>
                    <a href="{{ route('UsersAgreement') }}">согласие на обработку персональных данных</a>
                </div>
            </div>
            <div class="p-0">
                <div class="col-12">
                    <button type="submit" name="register" value="register"
                        class="btn btn-outline-info w-100 mt-3 mb-3">зарегестрироваться</button>
                </div>
            </div>

            <div class="p-0 mt-3">
                <div class="col-12">
                    <span>уже есть аккаунт?</span>
                    
                    <a href="{{ route('login') }}" class="w-100 ">
                        <button type="button" name="register" value="register"
                            class="btn btn-outline-info w-100 mt-3">войти</button>
                    </a>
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