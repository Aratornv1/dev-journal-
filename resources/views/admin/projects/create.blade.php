@extends('layouts.app')

@section('title', 'New project')

@section('content')
    <h1>New project</h1>
    @include('admin.projects._form', ['action' => route('admin.projects.store')])
@endsection
