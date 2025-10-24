<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">My Dashboard</h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto space-y-6">
        {{-- Quick actions --}}
        <div class="bg-white shadow rounded p-4">
            <h3 class="text-lg font-semibold mb-2">Quick Actions</h3>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('posts.create') }}"
                    class="inline-flex items-center px-3 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">New
                    Post</a>
                <a href="{{ route('posts.index') }}"
                    class="inline-flex items-center px-3 py-2 rounded bg-gray-100 hover:bg-gray-200">My Posts</a>
                <a href="{{ route('profile.edit') }}"
                    class="inline-flex items-center px-3 py-2 rounded bg-gray-100 hover:bg-gray-200">Edit Profile</a>
            </div>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white shadow rounded p-4">
                <p class="text-sm text-gray-500">My Posts</p>
                <p class="text-2xl font-bold">{{ $counts['my_posts'] ?? 0 }}</p>
            </div>
            <div class="bg-white shadow rounded p-4">
                <p class="text-sm text-gray-500">All Posts</p>
                <p class="text-2xl font-bold">{{ $counts['posts'] ?? 0 }}</p>
            </div>
        </div>

        {{-- My recent posts --}}
        <div class="bg-white shadow rounded p-4">
            <h3 class="font-semibold mb-2">My Recent Posts</h3>
            <ul class="space-y-2">
                @forelse ($recentMine ?? [] as $post)
                <li class="flex items-center justify-between">
                    <span class="truncate">{{ $post->title }}</span>
                    <a class="text-sm text-blue-600 hover:underline" href="{{ route('posts.edit', $post) }}">Edit</a>
                </li>
                @empty
                <li class="text-gray-500">No posts yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
</x-app-layout>