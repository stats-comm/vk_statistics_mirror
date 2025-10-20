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
                    
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link p-0 px-4 active " id="wall-tab" data-bs-toggle="tab" data-bs-target="#wall" type="button" role="tab" aria-controls="wall" aria-selected="true"><span>Метрики стены</span></button>
                        </li>
                        <!-- <li class="nav-item" role="presentation">
                            <button class="nav-link p-0 px-4" id="subs-tab" data-bs-toggle="tab" data-bs-target="#subs" type="button" role="tab" aria-controls="subs" aria-selected="false"><span>Метрики пользователей</span></button>
                        </li> -->
                    </ul>
                    
                    <div class="tab-content" id="myTabContent">
                        <!-- метрики стены -->
                        <aside class="tab-pane active" id="wall" role="tabpanel" aria-labelledby="wall-tab">
                            <!-- Кнопки метрик -->
                            <div class="d-flex flex-wrap justify-content-center mb-4">
                                <button type="button" class="btn btn-outline-info mx-2 mt-2 metric-btn" onclick="get_metrics(this)" value="likes">лайки</button>
                                <button type="button" class="btn btn-outline-info mx-2 mt-2 metric-btn" onclick="get_metrics(this)" value="views">просмотры</button>
                                <button type="button" class="btn btn-outline-info mx-2 mt-2 metric-btn" onclick="get_metrics(this)" value="comments">комментарии</button>
                                
                                <button type="button" class="btn btn-outline-info mx-2 mt-2 metric-btn" onclick="get_metrics(this)" value="audience_response">охват</button>
                                <button type="button" class="btn btn-outline-info mx-2 mt-2 metric-btn" onclick="get_metrics(this)" value="audience_engagement">вовлеченность</button>
                                
                                <button type="button" class="btn btn-outline-info mx-2 mt-2 metric-btn" onclick="get_metrics(this)" value="reposts">репосты</button>
                                <button type="button" class="btn btn-outline-info mx-2 mt-2 metric-btn" onclick="get_metrics(this)" value="cnt_posts">кол-во постов</button>
                            </div>
                            
                            <!-- График стены -->
                            <div class="d-flex flex-wrap justify-content-center mb-4">
                                <label for="dateRange">Выберите диапазон дней:</label>
                                <input type="range" id="dateRange" min="1" max="{{ $allowed_number_days }}" value="{{ $allowed_number_days }}"> 
                                <span id="rangeValue">{{ $allowed_number_days }} </span>
                            </div>
                            <div class="chart-container"  style="width: 100%; height: 400px;">
                                <svg id="metricsChart" width="100%" height="400" viewBox="0 0 600 400" preserveAspectRatio="xMidYMid meet"></svg>
                                <div id="tooltip"></div>
                            </div>

                            <div class="for_vk_element d-flex flex-wrap justify-content-center mt-5 mb-5">
                                <div id='vk_post_-127462529_1200'></div>
                            </div>  
                        </aside>
                        <!-- метрики подписчиков -->
                        <!-- <aside class="tab-pane fade" id="subs" role="tabpanel" aria-labelledby="subs-tab">
                            <div class="chart-container d-flex flex-wrap justify-content-center"  style="width: 100%; height: 100%;">
                                <svg id="mapChart" width="100%" height="400" viewBox="0 0 600 400" preserveAspectRatio="xMidYMid meet"></svg>
                                <div id="tooltip"></div>
                            </div>    
                        </aside> -->
                    </div>

                </div>
            </div>
        </div>
    </section>
    


    <script src=" {{ asset('js/analytiks.js') }} "></script>
    
    <script type="text/javascript">
        window.groups = @json($groups);
        window.valid_groups_most_posts = @json($valid_groups_most_posts);
        
        // window.groups_subscribers = @json($groups_subscribers);
        window.groups_subscribers_data = @json($groups_subscribers_data);

        document.getElementById('dateRange').addEventListener('input', function() {
            const days = this.value;
            document.getElementById('rangeValue').textContent = `${days} дней`;
            updateChart(days);
        });

        // document.addEventListener('DOMContentLoaded', function() {
        // // Обработчик события для переключения вкладок
        //     document.getElementById('subs-tab').addEventListener('shown.bs.tab', function() {
        //         create_map();
        //     });

        //     // Вызов функции при загрузке страницы, если вкладка активна
        //     if (document.querySelector('#subs-tab').classList.contains('active')) {
        //         create_map();
        //     }
        // });

    </script>

    <script type="text/javascript">
        
    </script>

@endsection

