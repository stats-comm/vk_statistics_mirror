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
                <button type="button" value="{{$key}}" class="list-group-item list-group-item-action" onclick="toggleActive(this)">            
                    {{$key}}
                </button>
            @endforeach

        
        </div>
    @endif
</div>

<div class="overflow-auto col-sm-10 mt-6" id="AnalytiksContainer" >
    <div>
        <button type="button" class="btn btn-outline-info" onclick="get_metrics(this)" value="likes">лайки</button>
        <button type="button" class="btn btn-outline-info" onclick="get_metrics(this)" value="comments">комментарии</button>
        <button type="button" class="btn btn-outline-info" onclick="get_metrics(this)" value="reposts">репосты</button>
        <button type="button" class="btn btn-outline-info" onclick="get_metrics(this)" value="subscribers">подписчики</button>
    </div>
    
    <svg width="600" height="400"></svg>    
</div>

<script>
    window.groups = @json($groups);
    window.notifications = @json($notifications);
</script>

<script src=" {{ asset('js/analytiks.js') }} "></script>



@endsection

@extends('layouts.footer')
