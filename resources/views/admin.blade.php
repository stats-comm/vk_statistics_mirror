@extends('layouts.base')

@extends('layouts.navbar')

@section('title') Админ панель @endsection

@section('nav_link') Админ панель @endsection

@section('content')


    <table class="table   mt-3 p-0 pl-2">
        <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">id</th>
            <th scope="col">Имя</th>
            <th scope="col">Логин</th>
            <th scope="col">вк id</th>
            <th scope="col">Прошлое вхождение</th>
            <th scope="col">Активен</th>
            <th scope="col"></th>
        </tr>
        </thead>
        <tbody> 
            @foreach($users as $key=>$user)
                <tr>
                    <th scope="row">{{ $key + 1 }}</th>
                    <th>{{ $user->id               }}</th>
                    <td>{{ $user->name             }}</td>
                    <td>{{ $user->email            }}</td>
                    <td>{{ $user->vk_user_id       }}</td>
                    <td>{{ $user->last_active      }}</td>
                    <td>{{ $user->is_active        }}</td>
                    <td class="d-flex justify-content-center align-items-center">
                        <form  method="POST" action="{{ route("admin.is_active", $user->id) }}" onsubmit="return confirmAction();">
                            @csrf
                            @if ($user->is_active)
                                <button type="submit" class="btn btn-outline-info">блокировать</button>
                            @else 
                                <button type="submit" class="btn btn-outline-info">разблокировать</button>
                            @endif    
                        </form>
                        <script>
                            function confirmAction() {
                                return confirm("Вы уверены, что хотите выполнить это действие?");
                            }
                        </script>
                    </td>
                    {{-- <td class="d-flex justify-content-center align-items-center">
                        <form  method="POST" action="{{ route("user.delete", $user->id) }}" onsubmit="return confirmAction();">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-info">удалить</button>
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

    @if ($notifications->isNotEmpty())
        <div class="alert custom-alert-info mt-3">
            @foreach ($notifications as $notification)
                <p>{{ $notification->data['message'] }}</p> 
            @endforeach
        </div>
    @endif

@endsection

@extends('layouts.footer')
