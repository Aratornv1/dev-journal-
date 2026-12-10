<article class="post-card">
    <p class="meta">{{ $post->localPublishedAt()?->format('j F Y') }} · {{ $post->readingMinutes() }} min read</p>
    <h3><a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a></h3>
    @if ($post->excerpt)
        <p>{{ $post->excerpt }}</p>
    @endif
</article>
