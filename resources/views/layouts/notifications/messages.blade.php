
@if ( session('message') )
    @if ( session('status') ) 
        <div class="col-sm-12 alert custom-alert-info mt-2">
            {{ session('message') }}
        </div>
    @else 
        <div class="col-sm-12 alert  alert-danger mt-2">
            {{ session('message') }}
        </div>
    @endif
@endif