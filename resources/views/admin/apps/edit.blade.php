@extends('admin.layouts.app')

@section('title', 'Edit Application')
@section('heading', 'Edit Application')
@section('subheading', $app->title)

@section('content')
    @include('admin.apps._form', [
        'app'    => $app,
        'action' => route('admin.apps.update', $app->id),
        'method' => 'PUT',
    ])
@endsection
