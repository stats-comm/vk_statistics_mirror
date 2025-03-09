
@if ($notifications->isNotEmpty())
    <div class="alert custom-alert-info mt-3">
        @foreach ($notifications as $notification)
            <p>{{ $notification->data['message'] }}</p> 
        @endforeach
    </div>
@endif 

