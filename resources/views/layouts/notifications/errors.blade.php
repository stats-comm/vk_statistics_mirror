

@if ( isset($errors) && $errors->any() ) 
    <div class="col-sm-12 alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif