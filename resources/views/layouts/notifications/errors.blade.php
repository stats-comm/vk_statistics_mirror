

@if ( isset($errors) && $errors->any() ) 
    @foreach ($errors->all() as $error)

        <div class="col-sm-12 alert alert-danger mt-2" id="notification">
            <ul>
                <li><p>{{ $error }}</p></li>
            </ul>
        </div>
    @endforeach
    
@endif