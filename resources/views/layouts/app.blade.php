@extends('layouts.base')

@section('main')
    <div class="d-flex flex-column min-vh-100">
        <div class="container my-4 flex-grow-1">
            @yield('content')
        </div>
        @include('layouts.components.footer')
    </div>
@endsection
@vite(['resources/js/app.js', 'resources/js/group-search.js'])ы