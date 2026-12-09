@extends('layouts.app')

@section('title', 'New post')

@section('content')
    <h1>New post</h1>
    @include('admin.posts._form', ['action' => route('admin.posts.store')])
@endsection
