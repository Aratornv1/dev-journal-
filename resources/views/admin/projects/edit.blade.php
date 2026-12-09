@extends('layouts.app')

@section('title', 'Edit project')

@section('content')
    <h1>Edit project</h1>
    @include('admin.projects._form', ['action' => route('admin.projects.update', $project)])
@endsection
