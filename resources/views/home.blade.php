@extends('layouts.base')

@section('title') Начальная страница @endsection

@section('nav_link') Начальная страница @endsection


@section('content')

    <p>Hello, {{ $name_cnt }}</p>
    <div class="col-sm-6">
        <form method="post" action="/brands">
            @csrf
            
            <input type="hidden" name="operation" value="добавить">

            <input style="color: #0DCAF0" class="form-control mt-3" type="text" name="url_brand" id="url_brand" placeholder="Введите ссылку группы" > 

            <button type="submit" class="btn btn-outline-info mt-3">отправить</button>
        </form>

        {{-- @if ($errors->any())
            <div class="alert alert-danger mt-3">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif --}}
        
    </div>
@endsection