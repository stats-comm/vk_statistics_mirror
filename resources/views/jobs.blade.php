@extends('layouts.base')

@extends('layouts.navbar')

@section('title') Задачи @endsection

@section('nav_link') Задачи @endsection

@section('content')
    
    @include('layouts.notifications.notification') 


    <h3>Текущие задачи</h3>
    <div class="overflow-auto col-sm-5" > 
        @if (count($jobs) == 0) 
            Активных задач нет 
        @else 
         
            <div style="min-height: 700px; overflow-y: auto;">
                <table class="table table-striped">
                    <thead class="table-sm">
                        <tr>
                            <th scope="col" class="text-center align-middle">#</th>
                            <th scope="col" class="text-center align-middle">id</th>
                            <th scope="col" class="text-center align-middle">id_группы</th>
                            <th scope="col" class="text-center align-middle">Интервал дней</th>
                            <th scope="col" class="text-center align-middle">Поставлена</th>
                            <th scope="col" class="text-center align-middle"></th>
                        </tr>
                    </thead>

                    <tbody> 
                        @foreach($jobs as $key=>$job)
                            <tr>
                                <th scope="row">{{ $key + 1 }}</th>
                                <td scope="row">{{ $job["id"] }}</td>
                                <td scope="row">{{ $job["name_group"] }}</td>
                                <td scope="row">{{ $job["interval_days"] }}</td>
                                <td scope="row">{{ $job["created_at"] }}</td>
                                <td>

                                    <form class="col-1" method="POST" action="{{ route('job.delete', $job["id"]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-info"> -  </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    
    <h3>Проваленные задачи</h3>
    <div class="overflow-auto col-sm-8" > 
        @if ((count($filed_jobs) == 0)) 
            Проваленных задач нет 
        @else 
         
            <div style="min-height: 700px; overflow-y: auto;">
                <table class="table table-striped">
                    <thead class="table-sm">
                        <tr>
                            <th scope="col" class="text-center align-middle">#</th>
                            <th scope="col" class="text-center align-middle"></th>
                        </tr>
                    </thead>

                    <tbody> 
                        @foreach($filed_jobs as $key=>$job)
                            <tr>
                                <th scope="row">{{ $key + 1 }}</th>
                                <td>

                                    <form class="col-1" method="POST" action="{{ route('group.delete', $job->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-info"> -  </button>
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
