@extends('layouts.app')

@section('title', $project->title)

@section('container', 'container-narrow')

@section('content')
    <a href="{{ route('projects.index') }}">&larr; All projects</a>

    <article class="post">
        <h1>{{ $project->title }}</h1>
        <p class="lead">{{ $project->summary }}</p>
        @include('partials.project-links', ['project' => $project])

        @if ($project->description)
            {{-- descriptionHtml() renders Markdown and escapes raw HTML. --}}
            <div class="post-body">{{ $project->descriptionHtml() }}</div>
        @endif
    </article>
@endsection
