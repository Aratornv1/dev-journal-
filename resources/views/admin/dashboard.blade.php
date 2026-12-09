@extends('layouts.app')

@section('title', 'Admin')

@section('content')
    <h1>Admin</h1>

    <div class="stats">
        @foreach ($counts as $label => $count)
            <div class="stat"><strong>{{ $count }}</strong> {{ $label }}</div>
        @endforeach
    </div>

    <p>
        <a class="btn" href="{{ route('admin.posts.create') }}">New post</a>
        <a class="btn" href="{{ route('admin.projects.create') }}">New project</a>
    </p>
    <p>
        <a href="{{ route('admin.posts.index') }}">Manage posts</a> ·
        <a href="{{ route('admin.projects.index') }}">Manage projects</a>
    </p>
@endsection
