@extends('layouts.base')

@extends('layouts.navbar')

@section('title') Обработка токена @endsection

@section('nav_link') Обработка токена @endsection

@section('content')
    <h1>обработка токена</h1>
    <script>

        const hash = window.location.hash.substring(1); 
        console.log(hash);

        const params = new URLSearchParams(hash);
        console.log(params);

        const accessToken = params.get('access_token');
        console.log(accessToken);

        const userId = params.get('user_id');
        console.log(userId);

        if (accessToken && userId) {
            console.log("параметры отобраны");

            sessionStorage.setItem('access_token', accessToken);
            sessionStorage.setItem('user_id', userId);
            
            // window.location.href = '/user/process_token'; // Переход на следующий этап
        }
    </script>
@endsection

@extends('layouts.footer')
