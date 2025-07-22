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
                <form method="post" action=" {{ route('tasks.update') }} " style="min-width: 22rem;">
                    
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
                            @foreach($list_shedule as $key=>$list_time)
                                <tr data-allowed="{{ $list_time['allowed_refresh_rate'] }}">
                                    <td>{{ $key }}</td>
                                    <td style="text-align: center;">{{ $list_time['allowed_refresh_rate'] }}</td>
                                    
                                    <td style="text-align: center;">
                                        <div class="time-inputs" data-group="{{ $key }}">
                                            @foreach($list_time['times'] as $time)
                                                <div class="row time-row">
                                                
                                                    <div class="col-sm-10 p-0 m-0">
                                                        <input name="schedule[{{ $key }}][]" value="{{ $time }}" type="text" class="form-control mb-1 d-block mx-auto timepicker" >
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
                        <div class="col-6">
                            <button class="btn btn-outline-info w-100 mb-3" type="submit" name="update">сохранить изменения</button>        
                        </div>
                    </div>

                </form>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        document.querySelector('tbody').addEventListener('click', function (event) {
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


                
            <!-- </div> -->
        @endif
</div>
    

@endsection
