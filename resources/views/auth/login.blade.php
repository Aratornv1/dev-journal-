@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <h1>Log in</h1>

    @include('partials.errors')

    <form method="POST" action="{{ url('/login') }}">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
        </div>
        <button class="btn" type="submit">Log in</button>
    </form>
@endsection
