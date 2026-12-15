<?php

use Illuminate\Support\Facades\Blade;

test('toast partial renders a dismissible toast', function () {
    session(['toast' => 'Task created.']);

    $html = view('partials.toast')->render();

    expect($html)
        ->toContain('toast-body')
        ->toContain('Task created.')
        ->toContain('data-dismiss="toast"');
});

test('toast partial renders nothing without a toast message', function () {
    expect(view('partials.toast')->render())->not->toContain('toast-body');
});

test('layout includes the toast message', function () {
    session(['toast' => 'Task created.']);

    $html = Blade::render("@extends('layouts.app')\n@section('content')\nPage body\n@endsection");

    expect($html)
        ->toContain('toast-body')
        ->toContain('Task created.')
        ->toContain('Page body');
});
