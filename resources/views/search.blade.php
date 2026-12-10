@extends('layouts.app')

@section('title', 'Search')

@section('content')
    <h1>Search</h1>

    @include('partials.errors')

    @include('partials.search-form', ['query' => $query])

    @if ($posts !== null)
        <h2>Results for “{{ $query }}”</h2>

        @if ($posts->isEmpty())
            <p class="muted">No posts found.</p>
        @else
            @include('partials.post-list', ['posts' => $posts])
        @endif

        {{ $posts->links('partials.pagination') }}
    @endif

    <p><a href="{{ route('posts.index') }}">&larr; All posts</a></p>
@endsection
