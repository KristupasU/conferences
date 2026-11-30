@extends('layout.app')

@section('content')
    <div class="container mt-4">
        @forelse($conferences as $conference)
            <div class="row justify-content-center mb-4">
                <div class="col-md-8 col-lg-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h2 class="card-title">
                                <a href="{{ url('/conferences/' . $conference->id) }}"
                                   class="text-decoration-none text-dark">
                                    {{ $conference->title }}
                                </a>
                            </h2>

                            <p class="card-text">
                                {{ $conference->description }}
                            </p>

                            <p class="card-text">
                                <strong>Location:</strong> {{ $conference->location }}
                            </p>

                            <hr>

                            <p class="text-muted mb-0"> Date
                                {{ $conference->start_time->format('Y-m-d H:i') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">No conferences found.</p>
        @endforelse
    </div>
@endsection
