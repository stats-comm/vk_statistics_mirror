@extends('layouts.base')

@extends('layouts.navbar')

@section('title') Группы @endsection

@section('nav_link') Группы @endsection

@section('content')
    


<section> 

    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="groups-tab" data-bs-toggle="tab" data-bs-target="#groups" type="button" role="tab" aria-controls="groups" aria-selected="true"><span>Группы</span></button>
        </li>
        {{-- <li class="nav-item" role="presentation">
            <button class="nav-link" id="schedule-tab" data-bs-toggle="tab" data-bs-target="#schedule" type="button" role="tab" aria-controls="schedule" aria-selected="false"><span>Расписание</span></button>
        </li> --}}
        @if ($role_id == 2)
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab" aria-controls="history" aria-selected="false"><span>История обновления</span></button>
            </li>
        @endif
    </ul>

    <div class="tab-content mt-3" id="myTabContent">
        <div class="tab-pane fade show active" id="groups" role="tabpanel" aria-labelledby="groups-tab">
            <section class="row mt-4">
                <div class="col-sm-4">
                    <form method="post" action="/groups" class="mb-4">
                        @csrf
                        <div class="form-group mb-3">
                            {{-- <input class="form-control" type="text" name="url_group" id="url_group" placeholder="ссылка на группу"> --}}
                            <input 
                                class="form-control" 
                                type="text" 
                                id="group_search" 
                                placeholder="Начните вводить название группы"
                                autocomplete="off"
                            >
                            <input type="hidden" name="url_group" id="url_group">
                            <div id="search_results" class="list-group"></div>

                        
                        </div>
                        
                        <div class="form-group mb-3">
                            <input class="form-control" type="text" name="date" id="date" value="{{ $allowed_number_days }}" placeholder="количество дней сбора статистики">
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="hidden" name="take_demographics" value="No" id="flexCheckIndeterminate">
                        </div>
                        <button type="submit" class="btn btn-outline-info w-100" name="add" value="add">добавить группу</button>
                    </form>

                    

                    {{-- <form method="post" action="{{ route('groups.update') }}" class="mb-4">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="action" value="update"> 
                        <button type="submit" class="btn btn-outline-info w-100">обновить все сейчас</button>
                    </form> --}}

                    @include('layouts.notifications.errors')
                    @include('layouts.notifications.messages')
                    @include('layouts.notifications.notification') 
                </div>    
                
                <div class="col-sm-8" >
                    @if ((count($groups) == 0)) 
                        <div class="alert alert-info">
                            группы еще не добавлены, добавьте в форме слева
                        </div>
                    @else 
                        
                        <div class="table-responsive" style="min-height: 700px;">
                            <table class="table table-striped table-hover transparent-table">
                                <thead class="table-sm">
                                    <tr>
                                        <th scope="col" class="text-center align-middle" style="border-left: hidden;">#</th>
                                        <th scope="col" class="text-center align-middle group-name">группа</th>
                                        <th scope="col" class="text-center align-middle">лайки</th>
                                        <th scope="col" class="text-center align-middle">просмотры</th>
                                        <th scope="col" class="text-center align-middle">комментарии</th>
                                        <th scope="col" class="text-center align-middle">подписчики</th>
                                        <th scope="col" class="text-center align-middle">посты</th>
                                        {{-- <th scope="col" class="text-center align-middle">интервал</th> --}}
                                        <th scope="col" class="text-center align-middle">прошлое обновление</th>
                                        <th scope="col" class="text-center align-middle" style="border-right: hidden;">удалить</th>
                                    </tr>
                                </thead>
                                <tbody> 
                                    @foreach($groups as $key=>$group)
                                        <tr>
                                            <th scope="row">{{ $key + 1 }}</th>

                                            <td class="group-name-cell"> <a target="_blank"  href="{{ $group->link }}">{{ $group->name }}</a> </td>
                                            <td class="text-center">{{ $group->likes                }}</td>
                                            <td class="text-center">{{ $group->views                }}</td>
                                            <td class="text-center">{{ $group->comments         }}</td>
                                            <td class="text-center">{{ $group->subscribers          }}</td>
                                            <td class="text-center">{{ $group->posts            }}</td>
                                            <td class="text-center">{{ $group->updated_at            }}</td>
                                            <td class="text-center" style="border-right: hidden;">
                                                <form method="POST" action="{{ route('group.delete', $group->id) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-info btn-sm"> — </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </section>
        </div>

        {{-- <div class="tab-pane fade" id="schedule" role="tabpanel" aria-labelledby="schedule-tab">
            <section class="overflow-auto col-sm" > 
                @if ((count($list_shedule) == 0)) 
                     
                    <div class="alert alert-info">
                        задач нет
                    </div>
                @else 
                
                    <form method="post" action="{{ route('tasks.update') }}" >
                        @csrf
                        <table class="table table-striped table-hover transparent-table">
                            <thead class="table-sm">
                                <tr>
                                    <th class="text-center">Группы</th>
                                    <th class="text-center">Разрешено</th>
                                    <th class="text-center">Время</th>
                                </tr>
                            </thead>
                            <tbody id="time_for_shed"> 
                                @foreach($list_shedule as $key => $list_time)
                                    <tr data-allowed="{{ $allowed_refresh_rate }}">
                                        <td class="group-name-cell"> <a target="_blank"  href="{{ $list_time['link'] }}">{{ $key }}</a> </td>
                                        <td class="text-center">{{ $allowed_refresh_rate }}</td>
                                        <td class="text-center">
                                            <div class="time-inputs" data-group="{{ $key }}">
                                                @foreach($list_time['times'] as $time)
                                                    <div class="row time-row">
                                                        <div class="col-sm-10 p-0 m-0">
                                                            <input name="schedule[{{ $key }}][]" value="{{ $time }}" type="text" class="form-control mb-1 d-block mx-auto timepicker">
                                                        </div>
                                                        <div class="col-sm-2 p-0 m-0">
                                                            <div class="d-flex gap-1 m-1">
                                                                <button type="button" class="btn btn_add_time btn-sm">+</button>
                                                                <button type="button" class="btn btn_remove_time btn-sm">−</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="row justify-content-center">
                            <div class="col-md-6">
                                <button class="btn btn-outline-info w-100 mb-3" type="submit" name="update">Сохранить изменения</button>
                            </div>
                        </div>
                    </form>

                    <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                document.querySelector('#time_for_shed').addEventListener('click', function (event) {
                                    const isAdd = event.target.classList.contains('btn_add_time');
                                    const isRemove = event.target.classList.contains('btn_remove_time');

                                    if (!isAdd && !isRemove) return;

                                    event.preventDefault();
                                    const currentRow = event.target.closest('.time-row');
                                    const timeInputsContainer = currentRow.closest('.time-inputs');
                                    const allowedCount = parseInt(currentRow.closest('tr').dataset.allowed);

                                    const groupKey = timeInputsContainer.getAttribute('data-group'); 

                                    if (isAdd) {
                                        const newTimeInputRow = document.createElement('div');
                                        newTimeInputRow.className = 'row time-row';

                                        const inputCol = document.createElement('div');
                                        inputCol.className = 'col-sm-10 p-0 m-0';

                                        const input = document.createElement('input');
                                        input.type = 'text';
                                        input.className = 'form-control mb-1 d-block mx-auto timepicker';
                                        input.setAttribute('name', `schedule[${groupKey}][]`);

                                        inputCol.appendChild(input);

                                        const buttonCol = document.createElement('div');
                                        buttonCol.className = 'col-sm-2 p-0 m-0';

                                        const buttonGroup = document.createElement('div');
                                        buttonGroup.className = 'd-flex gap-1 m-1';

                                        const addButton = document.createElement('button');
                                        addButton.type = 'button';
                                        addButton.className = 'btn btn_add_time btn-sm';
                                        addButton.textContent = '+';

                                        const removeButton = document.createElement('button');
                                        removeButton.type = 'button';
                                        removeButton.className = 'btn btn_remove_time btn-sm';
                                        removeButton.textContent = '−';

                                        buttonGroup.appendChild(addButton);
                                        buttonGroup.appendChild(removeButton);
                                        buttonCol.appendChild(buttonGroup);

                                        newTimeInputRow.appendChild(inputCol);
                                        newTimeInputRow.appendChild(buttonCol);
                                        timeInputsContainer.appendChild(newTimeInputRow);

                                        flatpickr(input, {
                                            enableTime: true,
                                            noCalendar: true,
                                            dateFormat: "H:i",
                                            time_24hr: true,
                                        });
                                    }

                                    if (isRemove) {
                                        currentRow.remove();
                                    }

                                    // Проверка лимита и отключение кнопок добавления, если достигнут предел
                                    const currentCount = timeInputsContainer.querySelectorAll('.timepicker').length;
                                    const addButtons = timeInputsContainer.querySelectorAll('.btn_add_time');

                                    addButtons.forEach(btn => {
                                        btn.disabled = currentCount >= allowedCount;
                                    });
                                });
                            });
                    </script>  
                @endif
            </section>
        </div> --}}
        @if ($role_id == 2)
            <div class="tab-pane fade" id="history" role="tabpanel" aria-labelledby="history-tab">
                <section class="row mt-4">   
                        @if ((count($ScheduledJobsLog) == 0)) 
                            <div class="alert alert-info">
                                обновлений еще не было
                            </div>
                        @else 
                            
                            <div class="table-responsive" style="min-height: 700px;">
                                <table class="table table-striped table-hover transparent-table">
                                    <thead class="table-sm">
                                        <tr>
                                            <th scope="col" class="text-center align-middle" style="border-left: hidden;">ид</th>
                                            <th scope="col" class="text-center align-middle group-name">группа</th>
                                            <th scope="col" class="text-center align-middle">обновление к</th>
                                            <th scope="col" class="text-center align-middle">запись задания обновлена</th>
                                            <th scope="col" class="text-center align-middle">комментарий фонового обработчика</th>

                                        </tr>
                                    </thead>
                                    <tbody> 
                                        @foreach($ScheduledJobsLog as $Schedule)
                                            <tr>
                                                <th scope="row">{{ $Schedule['id'] }}</th>
                                                <td class="group-name-cell"> <a target="_blank"  href="{{ $Schedule['link'] }}">{{ $Schedule['name'] }}</a> </td>
                                                <td class="text-center">{{ $Schedule['user_shedule_for'] }}</td>
                                                <td class="text-center">{{ $Schedule['user_updated_at'] }}</td>
                                                <td class="text-center">{{ $Schedule['comment'] }}</td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                </section>
            </div>    
        @endif
        
    </div>
</section>

@endsection

