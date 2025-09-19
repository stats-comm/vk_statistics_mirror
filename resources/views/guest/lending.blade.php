
@extends('layouts.base')

@section('content')
<section class="container-fluid d-flex flex-column justify-content-center align-items-center min-vh-100 p-4" >
    <div class="row w-100 align-items-center">
        <div class="d-flex flex-column justify-content-center" style="height: 5vh;">
            <h1 class="m-0 p-0 display-4">STATS.COMM</h1>
            <span style="mt-20 font-size: 20px">Следи за метриками групп без головняка</span>
        </div> {{-- анализируй | понимай | улучшай --}}
    </div>
</section>

<section class="row d-flex flex-column justify-content-center align-items-center min-vh-100 p-4">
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



<section class="row d-flex flex-column justify-content-center align-items-center min-vh-100 p-4">
    <div class="d-flex flex-wrap justify-content-around gap-3">

        <article class="col-sm-5 m-2 text-center"  style="width: 30rem;">
            <h3>Добавляешь ссылку</h3>            
            <img class="img-fluid" src="{{ asset('imgs/l_1.png') }}" alt="...">
        </article>

        <article class="col-sm-5 m-2 text-center"  style="width: 30rem;">
            <h3>Настраиваешь частоту</h3>
            <img class="img-fluid" src="{{ asset('imgs/l_2.png') }}" alt=""> 
        </article>
    </div>

    <div class="d-flex flex-wrap justify-content-around gap-3">
        <article class="col-sm-5 m-2 text-center"  style="width: 30rem;">
            <h3>Ждешь</h3>
            <img class="img-fluid" src="{{ asset('imgs/l_3.png') }}" alt=""> 
        </article>
        
        <article class="col-sm-5 m-2 text-center"  style="width: 30rem;">
            <h3>Смотришь графики, понимаешь, работает/нет → принимаешь решения</h3>
            <img class="img-fluid" src="{{ asset('imgs/l_4.png') }}" alt=""> 
        </article>
    </div>
</section>

<section class="row d-flex flex-column justify-content-center align-items-center min-vh-100 p-4">    
        <a href=" {{ route('wellcome') }} " class="col-sm-6 text-center">
            <button type="button" name="password_request" value="password_request" class="btn btn-outline-info w-100">добавь группу сейчас</button>
        </a>                    
</section>

@endsection


