
    <div class="collapse border-bottom" id="navbarToggleExternalContent">
        <div class="container" style="padding-left: 45">
            <!-- 'jobs.index' => 'Задачи', -->

            `@php
                $links = [
                    'admin.index' => 'админ панель',
                    'analytics_index' => 'аналитика',
                    'groups.index' => 'группы',
                    // 'tasks.index' => 'расписание обновлений',
                    'user.index' => 'настройки',
                    'logout' => 'выйти',
                ];

                if (auth()->user()->role_id != 2) {
                    unset($links[0]);
                }
                
            @endphp

            @foreach ($links as $route => $label)
                @if($route === 'admin.index' && auth()->user()->role_id !== 2)
                    @continue
                @endif

                @if(!request()->routeIs($route))
                    <a class="h7 d-block py-2" href="{{ route($route) }}">{{ $label }}</a>
                @endif
            @endforeach
        </div> 
    </div>

    <nav class="navbar navbar-dark ">
        <div class="container" style="padding-left: 25" id="nav_bar_container">

            <button class="navbar-toggler pt-1 pb-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarToggleExternalContent" aria-controls="navbarToggleExternalContent" aria-expanded="false" aria-label="Toggle navigation">
                
            <span> {{ Auth::user()->name }} </span>

            </button>
                
        </div>
    </nav>