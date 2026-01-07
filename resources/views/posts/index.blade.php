@extends('layouts.app')

@section('title', 'Posts')

@section('content')
<div class="card">
    <h1>Posts</h1>
    <a href="{{ route('posts.create') }}" class="btn">Create New Post</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Content</th>
                <th>User</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>{{ $post->title }}</td>
                    <td>{{ Str::limit($post->content, 50) }}</td>
                    <td>
                        <a href="{{ route('users.show', $post->user) }}">{{ $post->user->name }}</a>
                    </td>
                    <td>{{ $post->created_at->format('Y-m-d H:i:s') }}</td>
                    <td class="actions">
                        <a href="{{ route('posts.show', $post) }}" class="btn">View</a>
                        <a href="{{ route('posts.edit', $post) }}" class="btn">Edit</a>
                        <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No posts found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

