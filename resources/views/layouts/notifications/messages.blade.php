
@if ( session('message') )
    @if ( session('status') ) 
        <div class="col-sm-12 alert custom-alert-info mt-2" id="notification">
            <p>{{ session('message') }}</p>
        </div>
    @else 
        <div class="col-sm-12 alert  custom-alert-danger mt-2" id="notification">
            <p>{{ session('message') }}</p>
        </div>
    @endif
@endif