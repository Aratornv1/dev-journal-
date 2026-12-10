@extends('layouts.app')

@section('title', 'About')

@section('container', 'container-narrow')

@section('content')
    <h1>About me</h1>
    <p class="lead">
        @if (config('journal.author.name'))
            I'm {{ config('journal.author.name') }}, a student learning backend development.
        @else
            I'm a student learning backend development.
        @endif
        I write about each step so I understand it better.
    </p>

    <h2>What I work with</h2>
    <ul class="chips">
        <li>PHP</li>
        <li>Laravel</li>
        <li>SQL</li>
        <li>Git</li>
        <li>Docker</li>
    </ul>

    <h2>So far</h2>
    <ul class="timeline">
        <li><strong>December 2026.</strong> Built Dev Journal, set up CI and Docker.</li>
    </ul>

    @if (config('journal.author.github_url') || config('journal.author.email'))
        <h2>Contact</h2>
        @if (config('journal.author.github_url'))
            <p>GitHub: <a href="{{ config('journal.author.github_url') }}" rel="noopener">{{ config('journal.author.github_url') }}</a></p>
        @endif
        @if (config('journal.author.email'))
            <p>Email: <a href="mailto:{{ config('journal.author.email') }}">{{ config('journal.author.email') }}</a></p>
        @endif
    @endif
@endsection
