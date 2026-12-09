@extends('layouts.app')

@section('title', 'Projects (admin)')

@section('content')
    <h1>Projects</h1>
    <p><a class="btn" href="{{ route('admin.projects.create') }}">New project</a></p>

    <table>
        <thead>
            <tr><th>Title</th><th>Order</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($projects as $project)
                <tr>
                    <td>{{ $project->title }}</td>
                    <td>{{ $project->sort_order }}</td>
                    <td>
                        <a href="{{ route('admin.projects.edit', $project) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.projects.destroy', $project) }}"
                              onsubmit="return confirm('Delete this project?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn-link btn-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="muted">No projects yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
