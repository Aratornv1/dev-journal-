@include('partials.errors')

<form method="POST" action="{{ $action }}">
    @csrf
    @if ($post->exists)
        @method('PUT')
    @endif

    <div class="field">
        <label for="title">Title</label>
        <input id="title" name="title" type="text" maxlength="200" value="{{ old('title', $post->title) }}" required>
    </div>
    <div class="field">
        <label for="slug">Slug</label>
        <input id="slug" name="slug" type="text" maxlength="220" value="{{ old('slug', $post->slug) }}">
        <span class="hint">Lowercase letters, digits and hyphens. Leave empty to generate it from the title.</span>
    </div>
    <div class="field">
        <label for="excerpt">Excerpt</label>
        <input id="excerpt" name="excerpt" type="text" maxlength="300" value="{{ old('excerpt', $post->excerpt) }}">
    </div>
    <div class="field">
        <label for="body">Body</label>
        @include('admin.partials.code-toolbar', ['target' => 'body'])
        <textarea id="body" name="body" required>{{ old('body', $post->body) }}</textarea>
        <span class="hint">Markdown is supported: ## for a heading, **bold**, [link](https://example.com). To add code, choose its language, click "Insert code block" and paste the code between the ``` lines.</span>
    </div>
    <div class="field">
        <label for="published_at">Publication date</label>
        <input id="published_at" name="published_at" type="datetime-local"
               value="{{ old('published_at', $post->localPublishedAt()?->format('Y-m-d\TH:i')) }}">
        <span class="hint">Time zone: {{ config('journal.display_timezone') }}. Empty means a draft. A future date means a scheduled post.</span>
    </div>

    <button class="btn" type="submit">Save</button>
    <a href="{{ route('admin.posts.index') }}">Cancel</a>
</form>

<script src="{{ asset('js/admin-editor.js') }}"></script>
