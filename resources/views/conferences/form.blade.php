
@vite(['resources/css/app.css', 'resources/js/app.js'])
@extends('layout.app')

@section('create-form')
    <h1 class="login-title">
        {{ isset($conference) ? __('messages.edit_conference') : __('messages.new_conference') }}
    </h1>

    <div class="container mt-3">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <form method="POST" action="{{ $action }}">
                    @csrf

                    @if($method === 'PATCH')
                        @method('PATCH')
                    @endif

                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.title') }}</label>
                        <input type="text" name="title" class="form-control"
                               value="{{ old('title', $conference->title ?? '') }}">
                        @error('title')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.description') }}</label>
                        <textarea name="description" class="form-control">{{ old('description', $conference->description ?? '') }}</textarea>
                        @error('description')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.location') }}</label>
                        <input type="text" name="location" class="form-control"
                               value="{{ old('location', $conference->location ?? '') }}">
                        @error('location')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.start_date') }}</label>
                        <input type="date" name="start_date" class="form-control datepicker"
                               value="{{ old('start_date', isset($conference) ? $conference->start_time->format('Y-m-d') : '') }}">
                        @error('start_date')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.start_time') }}</label>
                        <input type="text" name="start_time" class="form-control timepicker"
                               value="{{ old('start_time', isset($conference) ? $conference->start_time->format('H:i') : '') }}">
                        @error('start_time')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.end_date') }}</label>
                        <input type="date" name="end_date" class="form-control datepicker"
                               value="{{ old('end_date', isset($conference) ? $conference->end_time->format('Y-m-d') : '') }}">
                        @error('end_date')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.end_time') }}</label>
                        <input type="text" name="end_time" class="form-control timepicker"
                               value="{{ old('end_time', isset($conference) ? $conference->end_time->format('H:i') : '') }}">
                        @error('end_time')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">
                            {{ isset($conference) ? __('messages.update') : __('messages.submit') }}
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
