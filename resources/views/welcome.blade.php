@extends('layout.main')

@section('content')
    <h1>Welcome</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('about') }}" class="btn btn-success mb-3">New post</a>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Title</th>
                <th scope="col">Content</th>
                <th scope="col">Slug</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($posts as $post)
                <tr>
                    <th scope="row">{{ $post->id }}</th>
                    <td>{{ $post->titre }}</td>
                    <td>{{ Str::limit($post->contenu, 80) }}</td>
                    <td><a href="{{ $post->visitUrl() }}">Visit</a></td>
                    <td>
                        <a href="{{ $post->editUrl() }}" class="btn btn-primary">
                            {{-- ton SVG pencil-square --}}
                            Edit
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No posts yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection