@extends('layouts.app')

@section('title', 'Search')

@section('content')
    <h1>Search</h1>

    @include('partials.errors')

    <form method="GET" action="{{ route('search') }}">
        <div class="field">
            <label for="q">Search posts by title</label>
            <input id="q" name="q" type="search" value="{{ $query }}" maxlength="100" required>
        </div>
        <button class="btn" type="submit">Search</button>
    </form>

    @if ($posts !== null)
        <h2>Results for “{{ $query }}”</h2>

        @forelse ($posts as $post)
            @include('partials.post-card', ['post' => $post])
        @empty
            <p class="muted">No posts found.</p>
        @endforelse

        {{ $posts->links('partials.pagination') }}
    @endif
@endsection
