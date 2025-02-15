@extends('layouts.base')

@extends('layouts.navbar')

@section('title') Обработка токена @endsection

@section('nav_link') Обработка токена @endsection

@section('content')
    <h1>обработка токена</h1>
    <script>
        console.log("Скрипт запущен");

        // Получаем якорь из URL
        const hash = window.location.hash.substring(1); // Убираем '#'
        const params = new URLSearchParams(hash);
        
        const accessToken = params.get('access_token');
        const userId = params.get('user_id');
        
        console.log('Access Token:', accessToken);
        console.log('User  ID:', userId);
        
        if (accessToken && userId) {
            // Отправляем токен на сервер
            fetch('user/upd_info', {
                method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json', // Добавьте этот заголовок для указания, что ожидаете ответ в формате JSON
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
            body: JSON.stringify({
                access_token: accessToken,
                user_id: userId
                })
            }).then(response => {
                if (response.ok) {
                    window.location.href = '/home'; // Перенаправление на нужный маршрут
                } else {
                    // Обработка ошибок
                    alert('Ошибка при сохранении токена.');
                }
            });
        } else {
            alert('Токен не найден.');
        }
    </script>
@endsection

@extends('layouts.footer')
