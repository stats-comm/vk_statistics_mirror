@extends('layouts.base')

@section('content')
    <section class="row d-flex flex-column justify-content-center align-items-center min-vh-100 p-4">
        <nav style="width: 22rem;" style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('lending') }}">lending</a></li>
                <li class="breadcrumb-item"><a href="{{ route('wellcome') }}">wellcome</a></li>
                <li class="breadcrumb-item"><a href="{{ route('wellcome') }}">login</a></li>
                <li class="breadcrumb-item active" aria-current="page">reset password</li>
            </ol>
        </nav>
        <form method="post" action=" {{ route('password.email') }} " style="width: 22rem;">
            @csrf

            <div class="form-outline" data-mdb-input-initialized="true">
                <input class="form-control mt-3" type="text" name="login" id="login" placeholder="логин-почта">
            </div>


            <div class="col-12">
                <button type="submit" name="btn_login" value="btn_login"
                    class="btn btn-outline-info w-100 mt-3">отправить</button>
            </div>
        </form>

    </section>

    <!-- Уведомления -->
    @include('layouts.notifications.errors')
    @include('layouts.notifications.messages')
@endsection
