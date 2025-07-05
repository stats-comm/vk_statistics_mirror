@extends('layouts.base')

@extends('layouts.navbar')

@section('title') Задачи @endsection

@section('nav_link') Задачи @endsection

@section('content')
    
    @include('layouts.notifications.notification') 

    <div class="overflow-auto col-sm-8" > 
        @if ((count($list_shedule) == 0)) 
            ошибка 
        @else 
            <div class="table-responsive" style="min-height: 700px;">

                <table class="table table-striped table-hover transparent-table">
                    <thead class="table-sm">
                        <tr>
                            <th scope="col" class="text-center align-middle">группы</th>
                            <th scope="col" class="text-center align-middle">время</th>
                        </tr>
                    </thead>
                    <tbody> 
                        @foreach($list_shedule as $key=>$list_time)
                            <tr>
                                <td scope="row">{{ $key }}</td>
                                <td>
                                    @foreach($list_time as $time)
                                        
                                        {{$time}} </br>
                                    
                                    @endforeach
                                </td>
                                        
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
</div>
    

@endsection
