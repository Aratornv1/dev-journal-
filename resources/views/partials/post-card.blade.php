<article class="card">
    <h2><a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a></h2>
    <p class="meta">{{ $post->localPublishedAt()?->format('j F Y') }}</p>
    @if ($post->excerpt)
        <p>{{ $post->excerpt }}</p>
    @endif
</article>
