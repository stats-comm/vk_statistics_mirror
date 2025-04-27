@extends('layouts.base')

@extends('layouts.navbar')

@section('title') Группы @endsection

@section('nav_link') Группы @endsection

@section('content')
    <div class="mt-4">
        <div class="col-sm-2" id="groupsContainer" >
            <div class="list-group">    
                    
                <h5 class="mt-2 mb-3" style="text-align: center">Группы</h5>
                @foreach($groups as $key=>$group)               
                    <button type="button" value="{{$key}}" class="list-group-item list-group-item-action" onclick="toggleActive(this)">            
                        {{$key}}
                    </button>
                @endforeach        
            </div>
        </div>
            <div class="col-sm-10" id="AnalytiksContainer" >
                <div>    
                    <button type="button" class="btn btn-outline-info mx-2" onclick="get_metrics(this)" value="likes">лайки</button>
                    <button type="button" class="btn btn-outline-info mx-2" onclick="get_metrics(this)" value="views">просмотры</button>
                    <button type="button" class="btn btn-outline-info mx-2" onclick="get_metrics(this)" value="comments">комментарии</button>
                    <button type="button" class="btn btn-outline-info mx-2" onclick="get_metrics(this)" value="subscribers">подписчики</button>
                    <button type="button" class="btn btn-outline-info mx-2" onclick="get_metrics(this)" value="reposts">репосты</button>
                    <button type="button" class="btn btn-outline-info mx-2" onclick="get_metrics(this)" value="cnt_posts">кол-во постов</button>
                </div>
                
                <svg width="600" height="400">
                </svg>
                <div id="tooltip"></div>
            </div>
    </div>
    
    <script>
        window.groups = @json($groups);
        window.notifications = @json($notifications);
        window.groups_subscribers = @json($groups_subscribers);
    </script>

    <script src=" {{ asset('js/analytiks.js') }} "></script>


@endsection

@extends('layouts.footer')
