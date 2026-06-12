@extends('admin.layouts.app')

@section('title', 'Add Application')
@section('heading', 'Add Application')
@section('subheading', 'Create a new app listing')

@section('content')
    @include('admin.apps._form', [
        'app'    => null,
        'action' => route('admin.apps.store'),
        'method' => 'POST',
    ])
@endsection
