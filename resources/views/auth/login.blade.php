@extends('layout.app')
@section('login-form')
    <h1 class="login-title">Login page</h1>
    <div class="container mt-3">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <form method="post" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" >
                    </div>

                    @error('login')
                    <div class="alert alert-danger">
                        Email or password is incorrect.
                    </div>
                    @enderror

                    <button type="submit" class="btn btn-primary">Login</button>
                </form>

            </div>
        </div>
    </div>
@endsection
