@extends('layouts.base')

@section('title') Начальная страница @endsection

@section('nav_link') Начальная страница @endsection

@section('content')

    <div class="col-sm-6">
        <form method="post" action="/groups">
            @csrf
            <input style="color: #0DCAF0" class="form-control mt-3" type="text" name="name_group" id="name_group" placeholder="Введите имя группы" > 
            <input style="color: #0DCAF0" class="form-control mt-3" type="text" name="url_brand" id="url_brand" placeholder="Введите ссылку группы" > 
            <button type="submit" class="btn btn-outline-info mt-3">добавить группу</button>
            
        </form>
    </div>    
             

    <div class="col-sm-6 mt-3">
        @if ((count($groups) == 0)) 
            Группы еще не добавлены, добавьте в форме ниже
        @else 
            <ul class="list-group">

                @foreach($groups as $group)
                    <li class="list-group-item">
                        <div class="row">
                            <a class="link-underline-light col-10" href="#">
                               <p class="" style="color: #0DCAF0"> {{ $group->name }} </p>
                            </a>
                            <form class="col-2" method="POST" action="{{ route("group.delete", $group->id )}}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-info">удалить</button>
                            </form>
                        </div>    
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

        {{-- @if ($errors->any())
            <div class="alert alert-danger mt-3">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif --}}
        
    </div>
@endsection