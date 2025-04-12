@extends('layouts.base')

@extends('layouts.navbar')

@section('title') Админ панель @endsection

@section('nav_link') Админ панель @endsection

@section('content')

    {{-- <div class="overflow-auto col-sm-14">
        <table class="table table-striped mt-3 p-0 pl-2">
            <thead class="table-sm text-center">
                <tr>
                    <th scope="col">id</th>
                    <th scope="col">Имя</th>
                    <th scope="col">Логин</th>
                    <th scope="col">вк id</th>
                    <th scope="col">Прошлое вхождение</th>
                    <th scope="col">Активен</th>
                    <th scope="col">Действия</th>
                </tr>
                </thead>
                <tbody> 
                    @foreach($users as $key=>$user)
                        <tr>
                            <th>{{ $user->id               }}</th>
                            <td>{{ $user->name             }}</td>
                            <td>{{ $user->email            }}</td>
                            <td>{{ $user->vk_user_id       }}</td>
                            <td>{{ $user->last_active      }}</td>
                            <td>{{ $user->is_active        }}</td>
                            <td class="d-flex justify-content-center align-items-center">
                                <form  method="POST" action="{{ route("admin.is_active", $user->id) }}">
                                    @csrf
                                    @if ($user->is_active)
                                        <button type="submit" class="btn btn-outline-info me-2">блокировать</button>
                                    @else 
                                        <button type="submit" class="btn btn-outline-info me-2">разблокировать</button>
                                    @endif    
                                </form>

                                <form  method="POST" action="{{ route("user.delete", $user->id) }}" onsubmit="return confirmAction();">                            
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-info">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
            </tbody>
        </table>
    </div> --}}

    <div class="mt-3">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button" role="tab" aria-controls="users" aria-selected="true"><span>Пользователи</span></button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="deamons-tab" data-bs-toggle="tab" data-bs-target="#deamons" type="button" role="tab" aria-controls="deamons" aria-selected="false"><span>Демоны</span></button>
            </li>
        </ul>
      
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="users" role="tabpanel" aria-labelledby="users-tab">
            
                <div class="overflow-auto col-sm-14">
                    <table class="table table-striped m-0 p-0 pl-2">
                        <thead class="table-sm text-center">
                            <tr>
                                <th scope="col">id</th>
                                <th scope="col">Имя</th>
                                <th scope="col">Логин</th>
                                <th scope="col">вк id</th>
                                <th scope="col">Прошлое вхождение</th>
                                <th scope="col">Активен</th>
                                <th scope="col">Действия</th>
                            </tr>
                            </thead>
                            <tbody> 
                                @foreach($users as $key=>$user)
                                    <tr>
                                        <th>{{ $user->id               }}</th>
                                        <td>{{ $user->name             }}</td>
                                        <td>{{ $user->email            }}</td>
                                        <td>{{ $user->vk_user_id       }}</td>
                                        <td>{{ $user->last_active      }}</td>
                                        <td>{{ $user->is_active        }}</td>
                                        <td class="d-flex justify-content-center align-items-center">
                                            <form  method="POST" action="{{ route("admin.is_active", $user->id) }}">
                                                @csrf
                                                @if ($user->is_active)
                                                    <button type="submit" class="btn btn-outline-info me-2">блокировать</button>
                                                @else 
                                                    <button type="submit" class="btn btn-outline-info me-2">разблокировать</button>
                                                @endif    
                                            </form>
            
                                            <form  method="POST" action="{{ route("user.delete", $user->id) }}" onsubmit="return confirmAction();">                            
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-info">Удалить</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                        </tbody>
                    </table>
                </div>
            
            </div>
            <div class="tab-pane fade" id="deamons" role="tabpanel" aria-labelledby="deamons-tab">
                <div class="overflow-auto col-sm-14">
                
                    <span>deamons</span>
                
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmAction() {
            return confirm("Вы уверены, что хотите выполнить это действие?");
        }
    </script>

    @include('layouts.notifications.errors')
    @include('layouts.notifications.messages')
    @include('layouts.notifications.notification')

@endsection

@extends('layouts.footer')
