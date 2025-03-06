@extends('layouts.base')

@section('title')  Подтверждение e-mail @endsection

@section('nav_link') Подтверждение e-mail @endsection

@extends('layouts.navbar')

@section('content')

    <p>Необходимо подтверждение e-mail</p>
    <form action="{{ route('verification.send') }}" method="POST">
        @csrf <!-- Это защита от CSRF-атак -->
        <button type="submit">Отправить повторно</button>
    </form>

    @if ($notifications->isNotEmpty())
    <div class="alert custom-alert-info mt-3">
        @foreach ($notifications as $notification)
            <p>{{ $notification->data['message'] }}</p> 
        @endforeach
    </div>
    @endif 

@endsection

@extends('layouts.footer')
