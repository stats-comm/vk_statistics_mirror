@extends('layouts.base')

@extends('layouts.navbar')

@section('title') Группы @endsection

@section('nav_link') Группы @endsection

@section('content')

<section class="row mt-4">
    <!-- Левая колонка с формами -->
    <div class="col-sm-4">
        <!-- Форма добавления группы -->
        <form method="post" action="/groups" class="mb-4">
            @csrf
            <div class="form-group mb-3">
                <input class="form-control" type="text" name="url_group" id="url_group" placeholder="ссылка на группу">
            </div>
            <div class="form-group mb-3">
                <input class="form-control" type="text" name="date" id="date" value="{{ $allowed_number_days }}" placeholder="количество дней сбора статистики">
            </div>
            <!-- <div class="form-group mb-3">
                <input class="form-control" type="time" name="time" id="time" value="22:00" placeholder="время автономного обновления">
            </div> -->

            <div class="form-check mb-3">
                <input class="form-check-input" type="hidden" name="take_demographics" value="No" id="flexCheckIndeterminate">
                <!-- <input class="form-check-input" type="checkbox" name="take_demographics" value="No" id="flexCheckIndeterminate"> -->
                <!-- <label class="form-check-label" for="flexCheckIndeterminate">
                    Собирать подписчиков
                </label> -->
            </div>
            <button type="submit" class="btn btn-outline-info w-100" name="add" value="add">добавить группу</button>
        </form>

        <!-- Форма обновления групп -->
        <form method="post" action="{{ route('groups.update') }}" class="mb-4">
            @csrf
            @method('PUT')

            <input type="hidden" name="action" value="update"> 
            <button type="submit" class="btn btn-outline-info w-100">обновить все</button>
        </form>
        <!-- Уведомления -->
        @include('layouts.notifications.errors')
        @include('layouts.notifications.messages')
        @include('layouts.notifications.notification') 
    </div>    

    <!-- Правая колонка с таблицей -->
    <div class="col-sm-8" >
        @if ((count($groups) == 0)) 
            <div class="alert alert-info">
                Группы еще не добавлены, добавьте в форме слева
            </div>
        @else 
        
            <div class="table-responsive" style="min-height: 700px;">
                <table class="table table-striped table-hover transparent-table">
                    <thead class="table-sm">
                        <tr>
                            <th scope="col" class="text-center align-middle" style="border-left: hidden;">#</th>
                            <th scope="col" class="text-center align-middle group-name">группа</th>
                            <th scope="col" class="text-center align-middle">лайки</th>
                            <th scope="col" class="text-center align-middle">просмотры</th>
                            <th scope="col" class="text-center align-middle">комментарии</th>
                            <th scope="col" class="text-center align-middle">подписчики</th>
                            <th scope="col" class="text-center align-middle">посты</th>
                            <th scope="col" class="text-center align-middle">интервал</th>
                            <th scope="col" class="text-center align-middle" style="border-right: hidden;">удалить</th>
                        </tr>
                    </thead>

                    <tbody> 
                        @foreach($groups as $key=>$group)
                            <tr>
                                <th scope="row">{{ $key + 1 }}</th>
                                <td class="group-name-cell">{{ $group->name                 }}</td>
                                <td class="text-center">{{ $group->likes                }}</td>
                                <td class="text-center">{{ $group->views                }}</td>
                                <td class="text-center"> {{ $group->cnt_comments         }}</td>
                                <td class="text-center">{{ $group->subscribers          }}</td>
                                <td class="text-center">{{ $group->cnt_posts            }}</td>
                                <td class="text-center">{{ $group->date_start           }}<br>
                                                        {{ $group->date_end             }}
                                </td>
                                <td class="text-center" style="border-right: hidden;">
                                    <form method="POST" action="{{ route('group.delete', $group->group_id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-info btn-sm"> —  </button>
                                        {{-- <button type="submit" class="btn btn-outline-info btn-sm">🗑️</button> --}}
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

