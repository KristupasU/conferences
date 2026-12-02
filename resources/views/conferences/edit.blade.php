@extends('conferences.create')
@section('create-form')
    <h1>Post editing</h1>

    @include('conferences.form', [
    'action' => url('/conferences/' . $conference->id),
    'method' => 'PATCH',
    'conference' => $conference
])
@endsection
