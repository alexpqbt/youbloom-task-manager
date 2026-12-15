@extends('layouts.app')

@section('title', 'Not Found')

@section('content')
    <div class="alert alert-warning" role="alert">
        The task or page you are looking for does not exist.
    </div>
    <a href="{{ route('tasks.index') }}">Back to tasks</a>
@endsection
