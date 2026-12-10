{{-- Published posts of one page, grouped by the year of publication. --}}
@foreach ($posts->getCollection()->groupBy(fn ($post) => $post->localPublishedAt()->format('Y')) as $year => $yearPosts)
    <section>
        <h2 class="year">{{ $year }}</h2>

        @foreach ($yearPosts as $post)
            <article class="post-row">
                <time class="meta" datetime="{{ $post->localPublishedAt()->toDateString() }}">{{ $post->localPublishedAt()->format('j M') }}</time>
                <div>
                    <h3><a href="{{ route('posts.show', $post->slug) }}">{{ $post->title }}</a></h3>
                    @if ($post->excerpt)
                        <p>{{ $post->excerpt }}</p>
                    @endif
                    <p class="meta">{{ $post->readingMinutes() }} min read</p>
                </div>
            </article>
        @endforeach
    </section>
@endforeach
