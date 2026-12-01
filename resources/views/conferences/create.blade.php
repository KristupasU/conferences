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
                        <textarea name="description" class="form-control">{{old('description')}}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">City</label>
                        <input type="text" name="location" class="form-control" value="{{old('location')}}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Starting date</label>
                        <input type="date" name="start_date" class="form-control datepicker" value="{{old('start_date')}}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Starting time</label>
                        <input type="text" name="start_time" class="form-control timepicker" value="{{old('start_time')}}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">End date</label>
                        <input type="date" name="end_date" class="form-control datepicker" value="{{old('end_date')}}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">End time</label>
                        <input type="text" name="end_time" class="form-control timepicker" value="{{old('end_time')}}">
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">
                            Submit
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
