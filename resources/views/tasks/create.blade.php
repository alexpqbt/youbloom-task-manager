@extends('layouts.app')

@section('title', 'New Task')

@section('content')
    <h1 class="h3 mb-3">New Task</h1>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('tasks.store') }}" novalidate>
                @csrf
                @include('tasks._form')
            </form>
        </div>
    </div>
@endsection
