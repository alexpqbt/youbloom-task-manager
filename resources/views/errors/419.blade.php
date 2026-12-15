@extends('layouts.app')

@section('title', 'Page Expired')

@section('content')
    <div class="alert alert-warning" role="alert">
        Your session expired. Please go back and try again.
    </div>
    <a href="{{ route('tasks.index') }}">Back to tasks</a>
@endsection
