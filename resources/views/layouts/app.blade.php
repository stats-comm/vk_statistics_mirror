@extends('layouts.base')

@section('main')
    <div class="container my-4">
        @yield('content')
    </div>
@endsection

@section('footer')
    @include('layouts.components.footer')
@endsection