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

<div class="overflow-auto col-sm-8 mt-6" id="AnalytiksContainer" >
    <svg width="600" height="400"></svg>    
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
        const buttons = document.querySelectorAll('.list-group-item');
        buttons.forEach(btn => btn.classList.remove('active'));

        button.classList.add('active');
    }
</script>

<script>
    window.groups = @json($groups);
    window.notifications = @json($notifications);
</script>

<script src=" {{ asset('js/analytiks.js') }} "></script>



@endsection

@extends('layouts.footer')
