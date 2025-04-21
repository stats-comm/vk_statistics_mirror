@extends('layouts.base')

@extends('layouts.navbar')

@section('title') Группы @endsection

@section('nav_link') Группы @endsection

@section('content')

<section class="row mt-4">
    <div class="col-sm-4">
        <form method="post" action="/groups">
            @csrf
            <input class="form-control" type="text" name="url_group" id="url_group" placeholder="Введите ссылку группы" > 
            <input class="form-control mt-3" type="text" name="date" id="date" placeholder="Введите количество дней" > 

            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" name="take_demographics" value="No" id="flexCheckIndeterminate">
                <label class="form-check-label" for="flexCheckIndeterminate">
                    Подписчики
                </label>
            </div>
            <button type="submit" class="btn btn-outline-info mt-3 w-100" name="add" value="add">Добавить группу</button>
        </form>

        <form method="post" action="{{ route('groups.update') }}">
            @csrf
            @method('PUT')

            <input type="hidden" name="action" value="update"> 
            <button type="submit" class="btn btn-outline-info w-100">Обновить все</button>
        </form>

        @include('layouts.notifications.errors')
        @include('layouts.notifications.messages')
        @include('layouts.notifications.notification') 
    </div>    
             
    <div class="overflow-auto col-sm-8" >
        @if ((count($groups) == 0)) 
            Группы еще не добавлены, добавьте в форме слева
        @else 
        
            <div style="min-height: 700px; overflow-y: auto;">
                <table class="table table-striped">
                    <thead class="table-sm">
                        <tr>
                            <th scope="col" class="text-center align-middle">#</th>
                            <th scope="col" class="text-center align-middle">Имя группы</th>
                            <th colspan="2" scope="col" class="text-center align-middle">Охват<br>(лайки/просмотры)</th>
                            <!-- <th colspan="2" scope="col" class="text-center align-middle">Лайки</th> -->
                            <!-- <th scope="col" class="text-center align-middle">Пр-ры</th> -->
                            <th scope="col" class="text-center align-middle">Ком-и</th>
                            <th scope="col" class="text-center align-middle">П-ки</th>
                            <th scope="col" class="text-center align-middle">Посты</th>
                            <th scope="col" class="text-center align-middle">Интервал</th>
                            <th scope="col" class="text-center align-middle"></th>
                        </tr>
                    </thead>

                    <tbody> 
                        @foreach($groups as $key=>$group)
                            <tr>
                                <th scope="row">{{ $key + 1 }}</th>
                                <td>{{ $group->name                 }}</td>
                                <td>{{ $group->likes                }}</td>
                                <td>{{ $group->views                }}</td>
                                <td>{{ $group->cnt_comments         }}</td>
                                <td>{{ $group->subscribers          }}</td>
                                <td>{{ $group->cnt_posts            }}</td>
                                <td>{{ $group->date_start           }}<br>
                                    {{ $group->date_end             }}
                                </td>
                                <td>

                                    <form class="col-1" method="POST" action="{{ route('group.delete', $group->group_id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-info"> -  </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>
    
@endsection

@extends('layouts.footer')
