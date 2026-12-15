@extends('layouts.app')

@section('title', 'Server Error')

@section('content')
    <div class="alert alert-danger" role="alert">
        Something went wrong. Please try again later.
    </div>
    <a href="{{ route('tasks.index') }}">Back to tasks</a>
@endsection
