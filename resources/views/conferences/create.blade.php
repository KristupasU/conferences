@extends('layout.app')
@section('login-form')
    <h1 class="login-title">New conference</h1>
    <div class="container mt-3">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <form method="post">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <input type="text" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="text" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Start time</label>
                        <input type="time" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">End time</label>
                        <input type="time" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
    </div>
@endsection
