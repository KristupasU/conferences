
@extends('layout.app')

@section('login-form')
    <h1 class="login-title">{{ __('messages.login_page') }}</h1>

    <div class="container mt-3">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <form method="post" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.email') }}</label>
                        <input type="email" name="email" class="form-control">

                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.password') }}</label>
                        <input type="password" name="password" class="form-control">

                        @error('password')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    @error('login')
                    <div class="alert alert-danger">
                        {{ __('messages.login_error') }}
                    </div>
                    @enderror

                    <button type="submit" class="btn btn-primary">
                        {{ __('messages.login') }}
                    </button>
                </form>

            </div>
        </div>
    </div>
@endsection
