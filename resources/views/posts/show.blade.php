@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <article>
        <h1>{{ $post->title }}</h1>
        <p class="meta">{{ $post->localPublishedAt()?->format('j F Y') }}</p>

        {{-- The body is plain text: escape first, then convert line breaks (rule P-7). --}}
        <div>{!! nl2br(e($post->body)) !!}</div>
    </article>

    <p><a href="{{ route('posts.index') }}">&larr; All posts</a></p>
@endsection
