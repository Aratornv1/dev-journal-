@extends('layouts.app')

@section('title', 'Edit post')

@section('content')
    <h1>Edit post</h1>
    @include('admin.posts._form', ['action' => route('admin.posts.update', $post)])
@endsection
