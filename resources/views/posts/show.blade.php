@extends('layouts.app')

@section('title', 'Post Details')

@section('content')
<div class="card">
    <h1>Post Details</h1>
    
    <div style="margin-bottom: 20px;">
        <strong>ID:</strong> {{ $post->id }}<br>
        <strong>Title:</strong> {{ $post->title }}<br>
        <strong>Content:</strong> {{ $post->content }}<br>
        <strong>User:</strong> <a href="{{ route('users.show', $post->user) }}">{{ $post->user->name }}</a><br>
        <strong>Created:</strong> {{ $post->created_at->format('Y-m-d H:i:s') }}
    </div>

    <div style="margin-top: 20px;">
        <a href="{{ route('posts.edit', $post) }}" class="btn">Edit</a>
        <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
        </form>
        <a href="{{ route('posts.index') }}" class="btn">Back to Posts</a>
    </div>
</div>
@endsection

