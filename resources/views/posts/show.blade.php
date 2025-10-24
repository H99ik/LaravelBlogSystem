@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white shadow rounded">
    <h2 class="text-3xl font-bold mb-4">{{ $post->title }}</h2>

    <p class="text-gray-600 mb-2">
        Category: <span class="font-semibold">{{ $post->category->name ?? 'Uncategorized' }}</span>
    </p>

    {{-- Optional: show author --}}
    @if($post->user)
    <p class="text-gray-600 mb-2">Author: <span class="font-semibold">{{ $post->user->name }}</span></p>
    @endif

    <p class="text-gray-500 text-sm mb-4">Published on {{ $post->created_at->format('d M Y') }}</p>

    @if ($post->image)
    <div class="mb-4">
        <img src="{{ asset('storage/' . $post->image) }}" alt="Post Image" class="max-h-96 rounded w-full object-cover">
    </div>
    @endif

    <div class="prose max-w-none">
        {!! nl2br(e($post->content)) !!}
    </div>

    {{-- Comments section --}}
    <div class="mt-8">
        <h3 class="text-lg font-semibold mb-3">Comments ({{ $post?->comments?->count() ?? 0 }})</h3>

        @forelse($post->comments ?? [] as $comment)
        <div class="mb-4 p-3 border rounded">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    <strong>{{ $comment->user ? $comment->user->name : 'Guest' }}</strong>
                    <span class="text-xs text-gray-500"> · {{ $comment->created_at->diffForHumans() }}</span>
                </div>

                {{-- Delete button (visible to admin or owner) --}}
                @auth
                @php
                $user = auth()->user();
                $canDelete = $user && ($user->role === 'admin' || $user->id === $comment->user_id);
                @endphp

                @if($canDelete)
                <form action="{{ route('comments.destroy', $comment) }}" method="POST"
                    onsubmit="return confirm('Delete this comment?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 text-sm">Delete</button>
                </form>
                @endif
                @endauth
            </div>

            <p class="mt-1 text-sm">{{ $comment->content }}</p>
        </div>
        @empty
        <p class="text-sm text-gray-500">No comments yet. Be the first to comment!</p>
        @endforelse

        {{-- Comment form --}}
        <div class="mt-6">
            <h4 class="font-medium mb-2">Leave a Comment</h4>

            {{-- If you require auth to comment, show login link instead --}}
            @guest
            <p class="mb-3 text-sm">Please <a href="{{ route('login') }}" class="text-blue-600">log in</a> to post a
                comment.</p>
            @endguest

            @auth
            <form action="{{ route('posts.comments.store', $post) }}" method="POST">
                @csrf
                <textarea name="content" rows="3"
                    class="w-full p-2 border rounded @error('content') border-red-500 @enderror"
                    placeholder="Write your comment...">{{ old('content') }}</textarea>

                @error('content')
                <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                @enderror

                <div class="mt-2">
                    <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded">Post Comment</button>
                </div>
            </form>
            @endauth
        </div>
    </div>

    <div class="mt-6">
        <a href="{{ route('posts.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Back to
            Posts</a>
    </div>
</div>
@endsection