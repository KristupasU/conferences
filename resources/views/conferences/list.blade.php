
@extends('layout.app')

@section('content')
    <h1>{{ __('messages.conference_list') }}</h1>

    <div class="container mt-4">
        @forelse($conferences as $conference)
            <div class="row justify-content-center mb-4">
                <div class="col-md-8 col-lg-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h3 class="card-title">
                                <a href="{{ url('/conferences/' . $conference->id) }}" class="text-dark">
                                    {{ $conference->title }}
                                </a>
                            </h3>

                            <p class="card-text">
                                {{ $conference->description }}
                            </p>

                            <p class="card-text">
                                {{ __('messages.location') }}: {{ $conference->location }}
                            </p>

                            <hr>

                            <p class="text-muted mb-0">
                                {{ __('messages.starting') }}:
                                {{ $conference->start_time->format('Y/m/d H:i') }} <br>

                                {{ __('messages.ending') }}:
                                {{ $conference->end_time->format('Y/m/d H:i') }}
                            </p>

                            <hr>

                            @auth
                                <div>
                                    <form action="{{ url('/conferences/' . $conference->id . '/edit') }}"
                                          method="GET" class="d-inline">
                                        <button type="submit" class="conference-btn">
                                            {{ __('messages.edit') }}
                                        </button>
                                    </form>

                                    <form action="{{ url('/conferences/' . $conference->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="conference-btn"
                                                onclick="return confirm(@json(__('messages.delete_confirmation')))">
                                            {{ __('messages.delete') }}
                                        </button>
                                    </form>
                                </div>
                            @endauth

                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">{{ __('messages.no_conferences') }}</p>
        @endforelse
    </div>
@endsection
