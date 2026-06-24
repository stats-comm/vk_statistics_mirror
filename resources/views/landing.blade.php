@extends('layouts.landing')

@section('lending')
    <section class="container-fluid d-flex flex-column justify-content-center align-items-center min-vh-100 p-4 screen">
        <div class="row w-100 align-items-center">
            <div class="d-flex flex-column">
                {{-- <h1 style="font-family: 'Inter', sans-serif; font-weight: 500; letter-spacing: 0.15em;
                                                   text-shadow: 
                                                       0 0 8px rgba(64, 224, 208, 0.6),
                                                       0 0 20px rgba(64, 224, 208, 0.3),
                                                       0 0 35px rgba(64, 224, 208, 0.15);" class="m-0 p-0 display-4">
                    STATS.COMM
                </h1>
                --}}
                <h1 class="m-0 p-0 display-4 glow-title">STATS.COMM</h1>
                <span style="font-size: 20px; margin-top: 5%">Данные — это пульс вашего сообщества. <br> Мы помогаем его
                    услышать</span>
            </div> {{-- анализируй | понимай | улучшай --}}
        </div>
    </section>

    <section class="row d-flex flex-column justify-content-center align-items-center min-vh-100 p-4 screen">
        <div class="row w-100 align-items-center justify-content-center">
            <div class="w-auto">

                <ul class="list-unstyled">
                    {{-- <li class="pt-3" style="font-size: 20px"> — надоело гадать, когда постить, чтобы их хоть кто-то
                        видел?</li>
                    <li class="pt-3" style="font-size: 20px"> — хочешь знать, когда твоя аудитория живая, а не спит?</li>
                    <li class="pt-3" style="font-size: 20px"> — хочешь сравнить свою группу с конкурентом?</li> --}}
                    <li class="pt-3" style="font-size: 20px">Понятная аналитика ВК</li>
                    <li class="pt-3" style="font-size: 20px">Графики метрик постов</li>
                    <li class="pt-3" style="font-size: 20px">Почасовая детализация</li>
                </ul>
            </div>
        </div>
    </section>



    <section class="row d-flex flex-column justify-content-center align-items-center min-vh-100 p-4 screen">
        <div class="d-flex flex-wrap justify-content-around gap-3">

            <article class="col-sm-5 m-2 text-center" style="width: 30rem;">
                <h3 style="font-size: 20px;">Добавляешь ссылку</h3>
                <img class="img-fluid" src="{{ asset('imgs/l_1.png') }}" alt="...">
            </article>

            <article class="col-sm-5 m-2 text-center" style="width: 30rem;">
                <h3 style="font-size: 20px;">Настраиваешь частоту</h3>
                <img class="img-fluid" src="{{ asset('imgs/l_2.png') }}" alt="">
            </article>
        </div>

        <div class="d-flex flex-wrap justify-content-around gap-3">
            <article class="col-sm-5 m-2 text-center" style="width: 30rem;">
                <h3 style="font-size: 20px;">Ждешь</h3>
                <img class="img-fluid" src="{{ asset('imgs/l_3.png') }}" alt="">
            </article>

            <article class="col-sm-5 m-2 text-center" style="width: 30rem;">
                <h3 style="font-size: 20px;">Смотришь графики, понимаешь, работает/нет → принимаешь решения</h3>
                <img class="img-fluid" src="{{ asset('imgs/l_4.png') }}" alt="">
            </article>
        </div>
    </section>

    <section class="row d-flex flex-column justify-content-center align-items-center min-vh-100 p-4 screen">

        <div class="d-flex flex-wrap justify-content-around gap-3">
            <article class="col-sm-5 m-2 text-center" style="width: 30rem;">
                <h3 style="font-size: 20px;">Free
                    <br><br>Бесплатный пробный период 15 дней
                </h3>
                <br>
                <p><a href="{{ route('wellcome') }}">Зарегистрироваться</a> / <a href="{{ route('login') }}">Войти</a> </p>
            </article>

            <article class="col-sm-5 m-2 text-center" style="width: 30rem;">
                <h3 style="font-size: 20px;">Pro:month
                    <br><br>При оплате на месяц 1 500 ₽
                </h3><br>
                <p>Продлить можно из <a href="{{ route('login') }}">личного кабинета</a></p>
            </article>

            <article class="col-sm-5 m-2 text-center" style="width: 30rem;">

                <h3 style="font-size: 20px;">Pro:year
                    <br><br>При оплате на год 12 000 ₽
                </h3><br>
                <p>Продлить можно из <a href="{{ route('login') }}">личного кабинета</a></p>
            </article>
        </div>

        {{-- <a href=" {{ route('wellcome') }} " class="col-sm-6 text-center">
            <button type="button" name="password_request" value="password_request" class="btn btn-outline-info w-100"
                style="font-size: 20px;">добавь группу сейчас</button>
        </a> --}}
    </section>


    <section class="row d-flex flex-column justify-content-center align-items-center min-vh-100 p-4 screen">

        <div class="d-flex flex-wrap justify-content-around gap-3">
            <article class="col-sm-5 m-2 text-center" style="width: 30rem;">
                <h2>КОНТАКТЫ</h2>

                <div class="text-center mt-5">
                    <p>ШАДРИН ДАНИЛ ЕВГЕНЬЕВИЧ</p>
                    <p>ИНН 222410322388 </p>
                    <p>SHADRIN-2002MAIL.RU@YANDER.RU</p>
                    <a href="https://vk.com/club215851831">Мы в ВКонтакте</a>
                </div>

                <div class="d-flex flex-column align-items-center mt-5">
                    <a href="{{ route('login') }}" class="h7 py-2">ВХОД</a>
                    <a href="{{ route('wellcome') }}" class="h7 py-2">РЕГИСТРАЦИЯ</a>
                    <a href="{{ route('PublicOfferta') }}" class="h7 py-2">ПУБЛИЧНАЯ ОФЕРТА</a>
                    <a href="{{ route('UsersAgreement') }}" class="h7 py-2">ПОЛЬЗОВАТЕЛЬСКОЕ СОГЛАШЕНИЕ</a>
                </div>

                <div class="mt-5">
                    <span class="py-2 px-5 mt-3">© 2024 — 2026</span>
                </div>

            </article>
        </div>
    </section>

    {{-- <section class="d-flex flex-column justify-content-end align-items-center screen footer-screen">
        @include('layouts.components.footer')
    </section> --}}
@endsection