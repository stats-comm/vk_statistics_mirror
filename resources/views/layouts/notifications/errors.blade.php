

@if ( isset($errors) && $errors->any() ) 
    @foreach ($errors->all() as $error)

        <div class="alert custom-alert-info mt-2" id="notification">
            <ul>
                <li><p>{{ $error }}</p></li>
            </ul>
        </div>
    @endforeach
    
@endif