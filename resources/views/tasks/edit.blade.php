@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <h1 class="h3 mb-3">Edit Task</h1>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('tasks.update', $task) }}" novalidate>
                @csrf
                @method('PUT')
                <input type="hidden" name="return_url" value="{{ old('return_url', $returnUrl) }}">
                @include('tasks._form')
            </form>
        </div>
    </div>
@endsection
