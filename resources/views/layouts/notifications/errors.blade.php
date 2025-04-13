

@if ( isset($errors) && $errors->any() ) 
    @foreach ($errors->all() as $error)

        <div class="col-sm-12 alert alert-danger mt-2">
            <ul>
                <li>{{ $error }}</li>
            </ul>
        </div>
    @endforeach
    
@endif