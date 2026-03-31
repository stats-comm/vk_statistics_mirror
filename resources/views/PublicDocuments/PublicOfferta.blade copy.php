@extends('layouts.base')


@section('content')
    <div class="col-12 col-lg-10 offset-lg-1">

        <div class="shadow-sm border-0 my-4">
            <div class="card-body p-4 p-md-5">
                <nav style="width: 22rem;" style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('lending') }}">lending</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('wellcome') }}">wellcome</a></li>
                        <li class="breadcrumb-item active" aria-current="page">FAQs</li>
                    </ol>
                </nav>
                <h1 class="mb-4 text-center fw-bold">
                    Frequently Asked Questions
                </h1>

            </div>
        </div>

    </div>
@endsection
