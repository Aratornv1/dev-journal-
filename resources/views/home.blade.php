@extends('layouts.app')

@section('title', 'Home')

@section('container', 'container-wide')

@section('content')
    <section class="hero">
        <h1>I am learning Laravel and writing down how it goes.</h1>
        <p class="lead">
            @if (config('journal.author.name'))
                Hi, I'm {{ config('journal.author.name') }}.
            @endif
            Here you can read what I figured out, where I got stuck, and see what I built.
        </p>
        <div class="actions">
            <a class="btn btn-large" href="{{ route('posts.index') }}">Read the blog</a>
            <a class="btn btn-large btn-outline" href="{{ route('projects.index') }}">See projects</a>
        </div>
    </section>

    <section class="home-section">
        <div class="section-header">
            <h2>Latest posts</h2>
            <a href="{{ route('posts.index') }}">All posts &rarr;</a>
        </div>

        @forelse ($posts as $post)
            @include('partials.post-card', ['post' => $post])
        @empty
            <p class="muted">No posts yet.</p>
        @endforelse
    </section>

    <section class="home-section">
        <div class="section-header">
            <h2>Featured projects</h2>
            <a href="{{ route('projects.index') }}">All projects &rarr;</a>
        </div>

        @if ($projects->isEmpty())
            <p class="muted">No projects yet.</p>
        @else
            <div class="project-grid">
                @foreach ($projects as $project)
                    <article class="card">
                        <h3><a href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a></h3>
                        <p class="muted">{{ $project->summary }}</p>
                        @include('partials.project-links', ['project' => $project])
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    @if (config('journal.learning_now'))
        <section class="highlight">
            <h2>What I'm learning now</h2>
            <p>{{ config('journal.learning_now') }}</p>
        </section>
    @endif
@endsection
