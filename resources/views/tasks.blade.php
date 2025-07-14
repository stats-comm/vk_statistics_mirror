@extends('layouts.base')

@extends('layouts.navbar')

@section('title') Задачи @endsection

@section('nav_link') Задачи @endsection

@section('content')
    
    @include('layouts.notifications.notification') 

    <div class="overflow-auto col-sm" > 
        <h5 class="text-center mt-1 mb-3">расписание обновлений</h5>    
        @if ((count($list_shedule) == 0)) 
            ошибка 
        @else 
        
            <!-- <div class="table-responsive " style="min-height: 700px;"> -->
                <form method="post" action=" {{ route('user.update_info') }} " style="min-width: 22rem;">
                    
                    @csrf

                    <table class="table table-striped table-hover transparent-table">
                        <thead class="table-sm">
                            <tr>
                                <th scope="col" class="text-center align-middle">группы</th>
                                <th scope="col" class="text-center align-middle">разрешено</th>

                                <th scope="col" class="text-center align-middle">время</th>
                            </tr>
                        </thead>
                        <tbody> 
                            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

                            @foreach($list_shedule as $key=>$list_time)
                                <tr>
                                    <td>{{ $key }}</td>
                                    <td style="text-align: center;">{{ $list_time['allowed_refresh_rate'] }}</td>
                                    
                                    <td style="text-align: center;">
                                        @foreach($list_time['times'] as $time)
                                            
                                            <input type="text" class="form-control mb-1 d-block mx-auto timepicker" value="{{ $time }}">
                                            <!-- <input  class="form-control mb-1 d-block mx-auto" 
                                                    style="margin-right: 3%; max-width: 21rem;" 
                                                    type="time" 
                                                    name="time[]" 
                                                    value="{{ $time }}"> -->
                                        @endforeach
                                    </td>
                                            
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="row justify-content-center">
                        <div class="col-6">
                            <button class="btn btn-outline-info w-100 mb-3" type="submit" name="update">сохранить изменения</button>        
                        </div>
                    </div>

                </form>
                
            <!-- </div> -->
        @endif
</div>
    

@endsection
