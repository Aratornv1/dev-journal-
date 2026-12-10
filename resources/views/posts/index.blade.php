@extends('layouts.app')

@section('title', 'Blog')

@section('content')
    <h1>Blog</h1>
    <p class="lead">Notes on what I build and learn.</p>

    @include('partials.search-form', ['query' => ''])

    @if ($posts->isEmpty())
        <p class="muted">No posts yet.</p>
    @else
        @include('partials.post-list', ['posts' => $posts])
    @endif

    {{ $posts->links('partials.pagination') }}
@endsection
