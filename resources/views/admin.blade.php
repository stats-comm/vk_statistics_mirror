@extends('layouts.base')

@extends('layouts.navbar')

@section('title') Админ панель @endsection

@section('nav_link') Админ панель @endsection

@section('content')

    <div class="overflow-auto col-sm-10">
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
                                <button type="submit" class="btn btn-outline-info">Удалить</button>
                            </form>
                        </td>
{{-- 
                        <td class="d-flex justify-content-center align-items-center">
                            <form  method="POST" action="{{ route("user.delete", $user->id) }}" onsubmit="return confirmAction();">
                                @csrf
                                <button type="submit" class="btn btn-outline-info">Удалить</button>
                            </form>
                            <script>
                                function confirmAction() {
                                    return confirm("Вы уверены, что хотите выполнить это действие?");
                                }
                            </script>
                        </td> --}}
                    </tr>
                @endforeach
            </tbody>
        </table>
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
