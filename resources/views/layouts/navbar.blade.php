
<div class="collapse border-bottom" style="background-color:#7787A0" id="navbarToggleExternalContent">
    <div class="container" style="padding-left: 0">
        @php
            $links = [
                'admin.index' => 'Админ панель',
                'analytics_index' => 'Аналитика',
                'groups.index' => 'Группы',
                'user.index' => 'Настройки',
                'logout' => 'Выйти',
            ];

            if (auth()->user()->role != "admin") {
                unset($links[0]);
            }
            
        @endphp

        @foreach ($links as $route => $label)
            @if($route === 'admin.index' && auth()->user()->role !== "admin")
                @continue
            @endif

            @if(!request()->routeIs($route))
                <a class="text-white h7 d-block py-2" href="{{ route($route) }}">{{ $label }}</a>
            @endif
        @endforeach
    </div> 

    {{-- <div class="container" style="padding-left: 0">         
        @if(auth()->user()->role == "admin") 
            <a class="text-white h7 d-block py-2 " href=" {{ route("admin.index") }} " >Админ панель</a>
        @endif
        <a class="text-white h7 d-block py-2 " href=" {{ route("analytics_index") }} " >Аналитика</a>

        @if(request()->is('user') || request()->is('admin') )
            <a class="text-white h7 d-block py-2 " href=" {{ route("groups.index") }} " >Группы</a>
        @else
            <a class="text-white h7 d-block py-2 " href=" {{ route("user.index") }} " >Настройки</a>
        @endif

        <a class="text-white h7 d-block py-2 " href=" {{ route("logout") }} " >Выйти</a>
    </div> --}}
</div>

<nav class="navbar navbar-dark " style="background-color: #7787A0">
    <div class="container" style="padding-left: 0">

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarToggleExternalContent" aria-controls="navbarToggleExternalContent" aria-expanded="false" aria-label="Toggle navigation">
            
        <span style="color: #E6E6E4"> {{ Auth::user()->name }} </span>

        </button>
            
    </div>
</nav>
