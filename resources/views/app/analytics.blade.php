@extends('layouts.app')

@extends('layouts.components.navbar')

@section('title') Группы @endsection

@section('nav_link') Группы @endsection

@section('content')
    <section class="analytics-section mt-4">
        <div class="container">
            <div class="row">
                <!-- Блок с группами -->
                <aside class="col-sm-2" id="groupsContainer">
                    <h5 class="mb-3 text-center">Имена групп</h5>

                    <div class="list-group">
                        @foreach($groups as $key => $group)
                            <button type="button" value="{{ $key }}" class="list-group-item list-group-item-action group-btn"
                                data-group-id="{{ $key }}">
                                {{ $key }}
                            </button>
                        @endforeach
                    </div>
                </aside>


                <!-- Блок с аналитикой -->
                <div class="col-sm-10" id="AnalytiksContainer">

                    <div class="tab-content" id="myTabContent">
                        <!-- метрики стены -->
                        <aside class="tab-pane active" id="wall" role="tabpanel" aria-labelledby="wall-tab">
                            <!-- Кнопки метрик -->
                            <div class="d-flex flex-wrap justify-content-center mb-4">
                                <button type="button" class="btn btn-outline-info mx-2 mt-2 metric-btn"
                                    onclick="get_metrics(this)" value="likes">лайки</button>
                                <button type="button" class="btn btn-outline-info mx-2 mt-2 metric-btn"
                                    onclick="get_metrics(this)" value="views">просмотры</button>
                                <button type="button" class="btn btn-outline-info mx-2 mt-2 metric-btn"
                                    onclick="get_metrics(this)" value="comments">комментарии</button>

                                {{-- <button type="button" class="btn btn-outline-info mx-2 mt-2 metric-btn"
                                    onclick="get_metrics(this)" value="audience_response">охват</button>
                                <button type="button" class="btn btn-outline-info mx-2 mt-2 metric-btn"
                                    onclick="get_metrics(this)" value="audience_engagement">вовлеченность</button> --}}

                                <button type="button" class="btn btn-outline-info mx-2 mt-2 metric-btn"
                                    onclick="get_metrics(this)" value="reposts">репосты</button>
                                {{-- <button type="button" class="btn btn-outline-info mx-2 mt-2 metric-btn"
                                    onclick="get_metrics(this)" value="cnt_posts">кол-во постов</button> --}}
                            </div>

                            <div class="chart-container" style="width: 100%; height: 400px;">
                                <div id="staked_linear_chart"></div>
                            </div>
                        </aside>
                    </div>

                </div>
            </div>
            {{-- суммарные метрики в разрезе часа --}}
            <div class="table-container"></div>

            <div class="for_vk_element d-flex flex-wrap justify-content-center mt-5 mb-5">
                <div id='vk_post_-127462529_1200'></div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src=" {{ asset('js/analytics.js') }} "></script>
    <script type="text/javascript">
        window.groups = @json($groups);
        window.HourlyMetrics = @json($HourlyMetrics);
        window.MostPosts = @json($MostPosts);

        // document.getElementById('dateRange').addEventListener('input', function() {
        //     const days = this.value;
        //     document.getElementById('rangeValue').textContent = `${days} дней`;
        //     updateChart(days);
        // });
    </script>

@endsection

{{--
window.valid_groups_most_posts = @json($valid_groups_most_posts);
window.postsMetrics_HourContext = @json($postsMetrics_HourContext); --}}