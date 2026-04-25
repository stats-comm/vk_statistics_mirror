@extends('layouts.app')

@extends('layouts.components.navbar')

@section('title') Обработка токена @endsection

@section('nav_link') Обработка токена @endsection

@section('content')
    <h1>обработка токена</h1>
    <script>

        const hash = window.location.hash.substring(1); 
        const params = new URLSearchParams(hash);

        const accessToken = params.get('access_token');
        console.log(accessToken);

        const userId = params.get('user_id');
        console.log(userId);

        if (accessToken && userId) {
            
            fetch('/user/upd_info', { 
                method: 'POST', 
                headers: { 
                    'Content-Type': 'application/json', 
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                },
                body: JSON.stringify({ access_token: accessToken, user_id: userId }) 
            
            }).then(
                response => { 
                    if (response.ok) { 
                        window.location.href = 'https://vkstatistics.ru/home';  
                        } 
                    else { 
                        // Обработка ошибок 
                        window.location.href = 'https://vkstatistics.ru/user'; 
                        alert('Ошибка при сохранении токена.'); 
                    } 
                }); 
        } else { 
            alert('Токен не найден.'); 
        };

    </script>



@endsection

@extends('layouts.components.footer')
