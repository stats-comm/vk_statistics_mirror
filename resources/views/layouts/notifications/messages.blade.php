
@if ( session('message') )
    @if ( session('status') ) 
        <div class="col-sm-12 alert custom-alert-info">
            {{ session('message') }}
        </div>
    @else 
        <div class="col-sm-12 alert  alert-danger">
            {{ session('message') }}
        </div>
    @endif
@endif