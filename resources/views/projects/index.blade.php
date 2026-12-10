@extends('layouts.app')

@section('title', 'Projects')

@section('container', 'container-wide')

@section('content')
    <h1>Projects</h1>
    <p class="lead">Things I built to learn something new.</p>

    @if ($projects->isEmpty())
        <p class="muted">No projects yet.</p>
    @else
        <div class="project-grid">
            @foreach ($projects as $project)
                <article class="card">
                    <h2>{{ $project->title }}</h2>
                    <p>{{ $project->summary }}</p>
                    @if ($project->description)
                        <p class="muted">{{ $project->description }}</p>
                    @endif
                    @include('partials.project-links', ['project' => $project])
                </article>
            @endforeach
        </div>
    @endif
@endsection
