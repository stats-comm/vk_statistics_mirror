
@if ($notifications->isNotEmpty())
    @foreach ($notifications as $notification)

        <div class="alert custom-alert-info mt-2">
            <p>{{ $notification->data['message'] }}</p> 
        </div>
    
    @endforeach
    
@endif 

