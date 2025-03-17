@extends('layouts.base')

@extends('layouts.navbar')

@section('title') Группы @endsection

@section('nav_link') Группы @endsection

@section('content')

<div class="overflow-auto col-sm-2 mt-6" id="groupsContainer" >

    @if ((count($groups) == 0)) 
        Групп нет
    @else 


        <div class="list-group">    
            
            <h5 style="text-align: center">Группы</h5>
            @foreach($groups as $key=>$group)               
                <button type="button" class="list-group-item list-group-item-action" onclick="toggleActive(this)">            
                    {{ $group->name}}
                </button>
            @endforeach

        
        </div>
    @endif
</div>


<script>
    function toggleActive(button) {
        const buttons = document.querySelectorAll('.list-group-item');
        buttons.forEach(btn => {
            btn.classList.remove('active');
        });
        button.classList.add('active');
    }

    function toggleActive(button) {
        // Удаление класса 'active' у всех кнопок
        const buttons = document.querySelectorAll('.list-group-item');
        buttons.forEach(btn => btn.classList.remove('active'));

        // Добавление класса 'active' к текущей кнопке
        button.classList.add('active');
    }
</script>

@endsection

@extends('layouts.footer')
