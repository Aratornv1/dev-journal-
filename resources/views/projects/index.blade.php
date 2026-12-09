@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <h1>Projects</h1>

    @forelse ($projects as $project)
        <article class="card">
            <h2>{{ $project->title }}</h2>
            <p>{{ $project->summary }}</p>
            @if ($project->description)
                <p class="muted">{{ $project->description }}</p>
            @endif
            <p>
                @if ($project->repo_url)
                    <a href="{{ $project->repo_url }}" rel="noopener">Repository</a>
                @endif
                @if ($project->live_url)
                    <a href="{{ $project->live_url }}" rel="noopener">Live site</a>
                @endif
            </p>
        </article>
    @empty
        <p class="muted">No projects yet.</p>
    @endforelse
@endsection
