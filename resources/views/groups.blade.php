@extends('layouts.base')

@extends('layouts.navbar')

@section('title') Группы @endsection

@section('nav_link') Группы @endsection

@section('content')

    <div class="col-sm-4 p-0 pr-2">
        <form method="post" action="/groups">
            @csrf
            {{-- <input style="color: #0DCAF0" class="form-control mt-3" type="text" name="name_group" id="name_group" placeholder="Введите имя группы" >  --}}
            <input style="color: #0DCAF0" class="form-control mt-3" type="text" name="url_group" id="url_group" placeholder="Введите ссылку группы" > 
            <input style="color: #0DCAF0" class="form-control mt-3" type="text" name="date" id="date" placeholder="Введите количество дней" > 
            
            <button type="submit" class="btn btn-outline-info mt-3 w-100" name="add" value="add">добавить группу</button>
        </form>

        <form method="post" action="{{ route('groups.update') }}">
            @csrf
            @method('PUT')
            
            <input type="hidden" name="action" value="update"> 
            <button type="submit" class="btn btn-outline-info w-100">Обновить все</button>
        </form>

        
        @if ( isset($errors) && $errors->any())
            <div class="alert alert-danger mt-3">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        
        @if ( session('message') )
            @if ( session('status') ) 
                <div class="col-sm-12 alert custom-alert-info mt-3">
                    {{ session('message') }}
                </div>
            @else 
                <div class="col-sm-12 alert  alert-danger mt-3">
                    {{ session('message') }}
                </div>
            @endif
        @endif
    </div>    
             
    <div class="overflow-auto col-sm-8 mt-3 p-0 pl-2" >
        @if ((count($groups) == 0)) 
            Группы еще не добавлены, добавьте в форме слева
        @else 
        
            <div style="height: 700px; overflow-y: auto;">
                <table class="table table-striped">
                    <thead class=" table-sm">
                        <tr>
                            <th scope="col" class="text-center align-middle">#</th>
                            <th scope="col" class="text-center align-middle">Имя группы</th>
                            <th scope="col" class="text-center align-middle">Л-и</th>
                            <th scope="col" class="text-center align-middle">Р-ы</th>
                            <th scope="col" class="text-center align-middle">Пр-ры</th>
                            <th scope="col" class="text-center align-middle">Ком-и</th>
                            <th scope="col" class="text-center align-middle">П-ков</th>
                            <th scope="col" class="text-center align-middle">Кол-во дней</th>
                            <th scope="col" class="text-center align-middle">Дата прошлого обновления</th>
                            <th scope="col" class="text-center align-middle"></th>
                        </tr>
                    </thead>

                    <tbody> 
                        @foreach($groups as $key=>$group)
                            <tr>
                                <th scope="row">{{ $key + 1 }}</th>
                                <td>{{ $group->name                 }}</td>
                                <td>{{ $group->likes                }}</td>
                                <td>{{ $group->reposts              }}</td>
                                <td>{{ $group->views                }}</td>
                                <td>{{ $group->cnt_comments         }}</td>
                                <td>{{ $group->subscribers          }}</td>
                                <td>{{ $group->time_interval_days   }}</td>
                                <td>{{ $group->timestamp            }}</td>
                                <td>

                                    <form class="col-1" method="POST" action="{{ route("group.delete", $group->group_id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-info">удалить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>


    
@endsection

@extends('layouts.footer')
