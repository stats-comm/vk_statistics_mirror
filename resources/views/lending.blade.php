
@extends('layouts.base')

@section('content')
<section class="container-fluid d-flex flex-column justify-content-center align-items-center min-vh-100 p-4" >
    <div class="row w-100 align-items-center">
        <div class="d-flex flex-column justify-content-center" style="height: 5vh;">
            <h1 class="m-0 p-0 display-4">STATS.COMM</h1>
            <span style="mt-20 font-size: 20px">Следи за метриками групп без головняка</span>
        </div>

        {{-- <div class="col-sm-8 d-flex align-items-center justify-content-center" style="height: 5vh">
            
            <div class="d-flex flex-column align-items-center mx-3"> 
                <h4 class="mb-0">анализируй</h4>
            </div>

            <div class="vr mx-3" style="height: 2rem; width: 2px; background-color: var(--text-color);"></div>

            <div class="d-flex flex-column align-items-center mx-3">
                <h4 class="mb-0">понимай</h4>
            </div>

            <div class="vr mx-3" style="height: 2rem; width: 2px; background-color: var(--text-color);"></div>

            <div class="d-flex flex-column align-items-center mx-3">
                <h4 class="mb-0">улучшай</h4>
            </div>
        </div> --}}
    </div>
</section>

<section>
    <div class="row w-100 align-items-center justify-content-center">
        <div class="w-auto">
            
            <ul class="list-unstyled">
                <li class="pt-3" style="font-size: 25px">    —   надоело гадать, когда постить, чтобы их хоть кто-то видел?</li>
                <li class="pt-3" style="font-size: 25px">    —   хочешь знать, когда твоя аудитория живая, а не спит?</li>
                <li class="pt-3" style="font-size: 25px">    —   хочешь сравнить свою группу с конкурентом?</li>
            </ul>
            <span class="pt-7" style="font-size: 25px">p.s... просто добавь группу...</span>
        </div>   
    </div>    
</section> 
{{-- 
<section class="row d-flex flex-column justify-content-center align-items-center min-vh-100 p-4">
    <h2 class="mb-3">тарифы</h2>
    <div class="d-flex flex-wrap justify-content-around gap-3">

        <article class="col-sm-5 m-2 subscription_card"  style="width: 22rem;">
            <h3>demo</h3>
            <ul class="list-unstyled">
                <li>возможность добавлять до 2 групп</li>
                <li>доступно 6 запросов за месяц</li>
                <li>доступ к графикам метрик сообществ</li>
            </ul>
        </article>

        <article class="col-sm-5 m-2 subscription_card subscription_card_disable"  style="width: 22rem;">
            <div class="ribbon-container">
                <div class="ribbon">
                    <span>скоро будет доступно</span>
                    <span>скоро будет доступно</span>
                    <span>скоро будет доступно</span>
                </div>
            </div>
            <h3>baza</h3>
            <ul class="list-unstyled">
                <li>возможность добавлять до 2 групп</li>
                <li>доступно 6 запросов за месяц</li>
                <li>доступ к графикам метрик сообществ</li>
            </ul>
        </article>

        <article class="col-sm-5 m-2 subscription_card subscription_card_disable"  style="width: 22rem;">
            <div class="ribbon-container">
                <div class="ribbon">
                    <span>скоро будет доступно</span>
                    <span>скоро будет доступно</span>
                    <span>скоро будет доступно</span>
                </div>
            </div>
            <h3>standart</h3>
            <ul class="list-unstyled">
                <li>возможность добавлять до 2 групп</li>
                <li>доступно 6 запросов за месяц</li>
                <li>доступ к графикам метрик сообществ</li>
            </ul>
        </article>

        <article class="col-sm-5 m-2 subscription_card subscription_card_disable"  style="width: 22rem;">
            
            <div class="ribbon-container">
                <div class="ribbon">
                    <span>скоро будет доступно</span>
                    <span>скоро будет доступно</span>
                    <span>скоро будет доступно</span>
                </div>
            </div>
            
            <h3>premium</h3>
            <ul class="list-unstyled">
                <li>возможность добавлять до 2 групп</li>
                <li>доступно 6 запросов за месяц</li>
                <li>доступ к графикам метрик сообществ</li>
            </ul>
        </article>
    </div>
</section> --}}



{{-- 
<section class="d-flex justify-content-center align-items-center min-vh-100">
    <div class="row w-100">

        <!-- Форма входа -->
        <article class="col-sm-5 d-flex justify-content-center">
            <form method="post" action=" {{ route('login.store') }} " class="w-100" style="max-width: 22rem;">
                @csrf
                <h5 class="text-center mb-4">вход</h5>

                <div class="form-outline" data-mdb-input-initialized="true">
                    <input class="form-control mt-3" type="text" name="login" id="login" placeholder="логин-почта" >
                    <input class="form-control mt-3" type="password" name="password" id="password" placeholder="пароль" >
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <button type="submit" name="btn_login" value="btn_login" class="btn btn-outline-info w-100 mt-3">войти</button>
                    </div>                     
                </div> 
            </form>
        </article>

        <div class="col-sm-1 d-flex justify-content-center">
            <div class="vr" style="width: 2px; height: 100%; background-color: var(--text-color);"></div>
        </div>
        
        <article class="col-sm-5  d-flex justify-content-center">
            <form method="post" action="{{ route('register.store') }}" class="w-100" style="max-width: 22rem;">
                @csrf
                <h5 class="text-center mb-4">регистрация</h5>

                <div class="form-outline" data-mdb-input-initialized="true">

                    <input class="form-control mt-3" type="text" name="email" id="email" placeholder="логин-почта" >
                    <input class="form-control mt-3" type="password" name="password" id="password" placeholder="пароль" >
                    <input class="form-control mt-3" type="password" name="password_confirmation" id="password_confirmation" placeholder="пароль повторно" >

                    <select class="form-control  mt-3" name="rate" aria-label="Default select example">
                        <option value="demo" selected>demo</option>
                        <!-- <option value="baza">baza</option> -->
                        <!-- <option value="standart">standart</option> -->
                    </select>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <button type="submit" name="register" value="register" class="btn btn-outline-info w-100 mt-3 mb-3">зарегестрироваться</button>        
                    </div>
                </div>
            </form>
        </article>

    </div>

</section> --}}

@endsection


