@include('partials.errors')

<form method="POST" action="{{ $action }}">
    @csrf
    @if ($project->exists)
        @method('PUT')
    @endif

    <div class="field">
        <label for="title">Title</label>
        <input id="title" name="title" type="text" maxlength="150" value="{{ old('title', $project->title) }}" required>
    </div>
    <div class="field">
        <label for="slug">Slug</label>
        <input id="slug" name="slug" type="text" maxlength="170" value="{{ old('slug', $project->slug) }}">
        <span class="hint">The address of the project page, for example seo-auditor. Leave empty to generate it from the title.</span>
    </div>
    <div class="field">
        <label for="summary">Short description</label>
        <input id="summary" name="summary" type="text" maxlength="300" value="{{ old('summary', $project->summary) }}" required>
        <span class="hint">One or two sentences, shown on the project card.</span>
    </div>
    <div class="field">
        <label for="description">Project page</label>
        @include('admin.partials.code-toolbar', ['target' => 'description'])
        <textarea id="description" name="description">{{ old('description', $project->description) }}</textarea>
        <span class="hint">Shown only on the project's own page. Markdown is supported. Write what the README does not say: why you built it, how to use it in real life.</span>
    </div>
    <div class="field">
        <label for="repo_url">Repository URL</label>
        <input id="repo_url" name="repo_url" type="text" maxlength="255" value="{{ old('repo_url', $project->repo_url) }}">
    </div>
    <div class="field">
        <label for="live_url">Live site URL</label>
        <input id="live_url" name="live_url" type="text" maxlength="255" value="{{ old('live_url', $project->live_url) }}">
        <span class="hint">Only http and https addresses are accepted.</span>
    </div>
    <div class="field">
        <label for="sort_order">Sort order</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $project->sort_order) }}">
    </div>

    <button class="btn" type="submit">Save</button>
    <a href="{{ route('admin.projects.index') }}">Cancel</a>
</form>

<script src="{{ asset('js/admin-editor.js') }}"></script>
