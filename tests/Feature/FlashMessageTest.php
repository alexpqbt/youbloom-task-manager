<?php

use Illuminate\Support\Facades\Blade;

test('flash partial renders a dismissible success alert', function () {
    session(['success' => 'Task created.']);

    $html = view('partials.flash')->render();

    expect($html)
        ->toContain('alert alert-success')
        ->toContain('Task created.')
        ->toContain('data-dismiss="alert"');
});

test('flash partial renders nothing without a success message', function () {
    expect(view('partials.flash')->render())->not->toContain('alert-success');
});

test('layout includes the flash message', function () {
    session(['success' => 'Task created.']);

    $html = Blade::render("@extends('layouts.app')\n@section('content')\nPage body\n@endsection");

    expect($html)
        ->toContain('alert-success')
        ->toContain('Task created.')
        ->toContain('Page body');
});
