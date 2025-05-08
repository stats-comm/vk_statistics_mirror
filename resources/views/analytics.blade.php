@extends('layouts.base')

@extends('layouts.navbar')

@section('title') Группы @endsection

@section('nav_link') Группы @endsection

@section('content')
    <section class="analytics-section mt-4">
        <div class="container">
            <div class="row">
                <!-- Блок с группами -->
                <aside class="col-sm-2" id="groupsContainer">
                    <div class="list-group">
                        <h5 class="mb-3 text-center">Имена групп</h5>
                        @foreach($groups as $key=>$group)
                            <button type="button"
                                    value="{{ $key }}"
                                    class="list-group-item list-group-item-action group-btn"
                                    data-group-id="{{ $key }}">
                                {{ $key }}
                            </button>
                        @endforeach
                    </div>
                </aside>


                <!-- Блок с аналитикой -->
                <div class="col-sm-10" id="AnalytiksContainer">
                    <!-- Кнопки метрик -->
                    <div class="d-flex flex-wrap justify-content-center mb-4">

                        <button type="button" class="btn btn-outline-info mx-2 metric-btn" onclick="get_metrics(this)" value="likes">лайки</button>
                        <button type="button" class="btn btn-outline-info mx-2 metric-btn" onclick="get_metrics(this)" value="views">просмотры</button>
                        <button type="button" class="btn btn-outline-info mx-2 metric-btn" onclick="get_metrics(this)" value="comments">комментарии</button>
                        <button type="button" class="btn btn-outline-info mx-2 metric-btn" onclick="get_metrics(this)" value="subscribers">подписчики</button>
                        <button type="button" class="btn btn-outline-info mx-2 metric-btn" onclick="get_metrics(this)" value="reposts">репосты</button>
                        <button type="button" class="btn btn-outline-info mx-2 metric-btn" onclick="get_metrics(this)" value="cnt_posts">кол-во постов</button>

                    </div>
                    
                    <!-- График -->
                    <div class="chart-container"  style="width: 100%; height: 400px;">
                        <svg id="metricsChart" width="100%" height="400" viewBox="0 0 600 400" preserveAspectRatio="xMidYMid meet"></svg>
                        <div id="tooltip" class="tooltip"></div>
                    </div>
                </div>
                
            </div>
        </div>
    </section>
    
    <script>
        window.groups = @json($groups);
        window.notifications = @json($notifications);
        window.groups_subscribers = @json($groups_subscribers);
    </script>

    <script src=" {{ asset('js/analytiks.js') }} "></script>
    <!-- <div class="mt-2">
        <div class="col-sm-2" id="groupsContainer" >
            <div class="list-group">    
                    
                <h5 class="mb-1 pb-1" style="text-align: center">Имена групп</h5>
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
    </div> -->
    
    
    


@endsection

