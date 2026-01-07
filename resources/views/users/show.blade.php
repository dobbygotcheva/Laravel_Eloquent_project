@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="card">
    <h1>User Details</h1>
    
    <div style="margin-bottom: 20px;">
        <strong>ID:</strong> {{ $user->id }}<br>
        <strong>Name:</strong> {{ $user->name }}<br>
        <strong>Email:</strong> {{ $user->email }}<br>
        <strong>Created:</strong> {{ $user->created_at->format('Y-m-d H:i:s') }}
    </div>

    <div style="margin-top: 20px;">
        <a href="{{ route('users.edit', $user) }}" class="btn">Edit</a>
        <form action="{{ route('users.destroy', $user) }}" method="POST" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
        </form>
        <a href="{{ route('users.index') }}" class="btn">Back to Users</a>
    </div>
</div>

<div class="card">
    <h2>Posts ({{ $user->posts->count() }})</h2>
    
    @if($user->posts->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($user->posts as $post)
                    <tr>
                        <td>{{ $post->id }}</td>
                        <td>{{ $post->title }}</td>
                        <td>{{ Str::limit($post->content, 50) }}</td>
                        <td>{{ $post->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>
                            <a href="{{ route('posts.show', $post) }}" class="btn">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>This user has no posts yet.</p>
    @endif

    <div style="margin-top: 20px;">
        <a href="{{ route('posts.create') }}?user_id={{ $user->id }}" class="btn btn-success">Create Post for This User</a>
    </div>
</div>
@endsection

