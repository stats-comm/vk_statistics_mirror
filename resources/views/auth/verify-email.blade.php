@extends('layouts.app')

@section('title')  Подтверждение e-mail @endsection

@section('nav_link') Подтверждение e-mail @endsection

@extends('layouts.components.navbar')

@section('content')

    <p>Необходимо подтверждение e-mail</p>
    
    <form action="{{ route('verification.send') }}" method="POST">
        @csrf 
        <button type="submit">Отправить повторно</button>
    </form>

    <!-- Уведомления -->
    @include('layouts.notifications.errors')
    @include('layouts.notifications.messages')
    @include('layouts.notifications.notification')

@endsection

@extends('layouts.components.footer')
