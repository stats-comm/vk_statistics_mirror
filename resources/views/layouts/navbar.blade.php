
<div class="collapse border-bottom" style="background-color:#7787A0" id="navbarToggleExternalContent">
    <div class="container" style="padding-left: 0"> 
        {{-- @dd(auth()->user()->role) --}}
        
        @if(auth()->user()->role == "admin") 
            <a class="text-white h7 d-block py-2 " href=" {{ route("admin.index") }} " >Админ панель</a>
        @endif
        
        @if(request()->is('user') || request()->is('admin') )
            <a class="text-white h7 d-block py-2 " href=" {{ route("groups.index") }} " >Статистика</a>
        @else
            <a class="text-white h7 d-block py-2 " href=" {{ route("user.index") }} " >Настройки</a>
        @endif

        {{-- <a class="text-white h7 d-block py-2 " href="#" >Клипы и видео</a> --}}
        {{-- <a class="text-white h7 d-block py-2 " href="#" >Очетность</a> --}}


        <a class="text-white h7 d-block py-2 " href=" {{ route("logout") }} " >Выйти</a>
    </div>
</div>

<nav class="navbar navbar-dark " style="background-color: #7787A0">
    <div class="container" style="padding-left: 0">

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarToggleExternalContent" aria-controls="navbarToggleExternalContent" aria-expanded="false" aria-label="Toggle navigation">
            
        <span style="color: #E6E6E4"> {{ Auth::user()->name }} </span>

        </button>
            
    </div>
</nav>
