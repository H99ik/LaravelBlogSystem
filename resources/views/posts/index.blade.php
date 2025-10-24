@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Posts</h1>
        <a href="{{ route('posts.create') }}"
            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400">
            Add Post
        </a>
    </div>

    @if (session('status'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
        {{ session('status') }}
    </div>
    @endif

    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full text-left">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 w-16">#</th>
                    <th class="px-4 py-3 w-24">Image</th>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">Tags</th>
                    <th class="px-4 py-3 w-56">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                <tr class="border-t">
                    <td class="px-4 py-3">{{ $post->id }}</td>

                    {{-- thumbnail cell --}}
                    <td class="px-4 py-3">
                        @php
                        $thumb = $post->thumbnail ?? $post->image;
                        @endphp

                        @if($thumb)
                        <a href="{{ asset('storage/' . $post->image) }}" target="_blank" rel="noopener"
                            aria-label="Open full image for {{ $post->title }}">
                            <img loading="lazy" src="{{ asset('storage/' . $thumb) }}"
                                alt="{{ Str::limit($post->title, 40) }}" class="w-20 h-12 object-cover rounded">
                        </a>
                        @else
                        <div
                            class="w-20 h-12 bg-gray-100 flex items-center justify-center text-xs text-gray-400 rounded">
                            No image
                        </div>
                        @endif
                    </td>

                    <td class="px-4 py-3">{{ $post->title }}</td>
                    <td class="px-4 py-3">{{ $post->category->name ?? '-' }}</td>
                    <td class="px-4 py-3">
                        @forelse($post->tags ?? [] as $tag)
                        <span class="px-2 py-1 text-xs bg-gray-200 rounded">{{ $tag->name }}</span>
                        @empty
                        <span class="text-xs text-gray-400">—</span>
                        @endforelse
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('posts.edit', $post) }}"
                                class="px-3 py-1 text-sm bg-yellow-500 text-white rounded hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                                Edit
                            </a>

                            <form action="{{ route('posts.destroy', $post) }}" method="POST"
                                onsubmit="return confirm('Delete this post?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-400">
                                    Delete
                                </button>
                            </form>

                            <a href="{{ route('posts.show', $post) }}"
                                class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">
                                View
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">No posts yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $posts->links() }}
    </div>
</div>
@endsection