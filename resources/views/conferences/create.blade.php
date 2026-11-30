@vite(['resources/css/app.css', 'resources/js/app.js'])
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
                        <input type="text" name="title" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <input type="text" name="description" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Starting date</label>
                        <input type="date" name="start_date" class="form-control datepicker">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Starting time</label>
                        <input type="text" name="start_time" class="form-control timepicker">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">End date</label>
                        <input type="date" name="end_date" class="form-control datepicker">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">End time</label>
                        <input type="text" name="end_time" class="form-control timepicker">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Submit
                    </button>
                </form>

            </div>
        </div>
    </div>
@endsection
