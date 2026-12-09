@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <h1>{{ config('app.name') }}</h1>
    <p>A personal blog and portfolio. Here I write about what I learn while building things with Laravel.</p>

    <h2>Latest posts</h2>
    @forelse ($posts as $post)
        @include('partials.post-card', ['post' => $post])
    @empty
        <p class="muted">No posts yet.</p>
    @endforelse

    <p><a href="{{ route('posts.index') }}">All posts</a></p>
@endsection
