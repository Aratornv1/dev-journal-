@extends('layouts.app')

@section('title', 'Posts (admin)')

@section('content')
    <h1>Posts</h1>
    <p><a class="btn" href="{{ route('admin.posts.create') }}">New post</a></p>

    <table>
        <thead>
            <tr><th>Title</th><th>Status</th><th>Date</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($posts as $post)
                <tr>
                    <td>{{ $post->title }}</td>
                    <td><span class="badge">{{ $post->status() }}</span></td>
                    <td>{{ $post->localPublishedAt()?->format('Y-m-d H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.posts.edit', $post) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}"
                              onsubmit="return confirm('Delete this post?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn-link btn-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">No posts yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $posts->links('partials.pagination') }}
@endsection
