@extends('layouts.app')

@section('title', 'Posts')

@section('content')
    <h1>Posts</h1>

    @forelse ($posts as $post)
        @include('partials.post-card', ['post' => $post])
    @empty
        <p class="muted">No posts yet.</p>
    @endforelse

    {{ $posts->links('partials.pagination') }}
@endsection
