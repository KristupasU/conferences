@extends('layout.app')

@section('create-form')
    <h1 class="login-title">New conference</h1>

    <div class="container mt-3">
        <div class="row justify-content-center">
            <div class="col-md-6">

                @include('conferences.form', [
                    'action' => url('/conferences/create'),
                    'method' => 'POST'
                ])

            </div>
        </div>
    </div>
@endsection
