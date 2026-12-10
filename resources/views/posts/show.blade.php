@extends('layouts.app')

@section('title', $post->title)

@section('container', 'container-narrow')

@section('content')
    <a href="{{ route('posts.index') }}">&larr; All posts</a>

    <article class="post">
        <h1>{{ $post->title }}</h1>
        <p class="meta">{{ $post->localPublishedAt()?->format('j F Y') }} · {{ $post->readingMinutes() }} min read</p>
        @if ($post->excerpt)
            <p class="lead">{{ $post->excerpt }}</p>
        @endif

        {{-- bodyHtml() renders Markdown and escapes raw HTML (rule P-7). --}}
        <div class="post-body">{{ $post->bodyHtml() }}</div>
    </article>

    @if ($previous || $next)
        <nav class="post-neighbours" aria-label="More posts">
            @if ($previous)
                <a class="neighbour" href="{{ route('posts.show', $previous->slug) }}" rel="prev">
                    <span class="meta">&larr; Previous</span>
                    {{ $previous->title }}
                </a>
            @endif
            @if ($next)
                <a class="neighbour neighbour-next" href="{{ route('posts.show', $next->slug) }}" rel="next">
                    <span class="meta">Next &rarr;</span>
                    {{ $next->title }}
                </a>
            @endif
        </nav>
    @endif
@endsection
