<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Admin Dashboard</h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto space-y-6">
        {{-- Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white shadow rounded p-4">
                <p class="text-sm text-gray-500">Total Posts</p>
                <p class="text-2xl font-bold">{{ $counts['posts'] ?? 0 }}</p>
            </div>
            <div class="bg-white shadow rounded p-4">
                <p class="text-sm text-gray-500">My Posts</p>
                <p class="text-2xl font-bold">{{ $counts['my_posts'] ?? 0 }}</p>
            </div>
            <div class="bg-white shadow rounded p-4">
                <p class="text-sm text-gray-500">Users</p>
                <p class="text-2xl font-bold">{{ $counts['users'] ?? 0 }}</p>
            </div>
        </div>

        {{-- Admin Tools (your snippet) --}}
        <div class="bg-white shadow rounded p-4">
            <h2 class="text-xl font-semibold mb-3">Admin Tools</h2>
            <ul class="list-disc pl-5 space-y-2">
                <li><a class="text-blue-600 hover:underline" href="{{ route('posts.index') }}">Manage all posts</a></li>
                @if (Route::has('categories.index'))
                <li><a class="text-blue-600 hover:underline" href="{{ route('categories.index') }}">Manage
                        categories</a></li>
                @endif
                @if (Route::has('tags.index'))
                <li><a class="text-blue-600 hover:underline" href="{{ route('tags.index') }}">Manage tags</a></li>
                @endif
                <li><span class="text-gray-600">User management (coming soon)</span></li>
            </ul>
        </div>

        {{-- Recent posts --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white shadow rounded p-4">
                <h3 class="font-semibold mb-2">Recent Posts (All)</h3>
                <ul class="space-y-2">
                    @forelse ($recentAll ?? [] as $post)
                    <li class="flex items-center justify-between">
                        <span class="truncate">{{ $post->title }}</span>
                        <a class="text-sm text-blue-600 hover:underline"
                            href="{{ route('posts.edit', $post) }}">Edit</a>
                    </li>
                    @empty
                    <li class="text-gray-500">No posts yet.</li>
                    @endforelse
                </ul>
            </div>

            <div class="bg-white shadow rounded p-4">
                <h3 class="font-semibold mb-2">My Recent Posts</h3>
                <ul class="space-y-2">
                    @forelse ($recentMine ?? [] as $post)
                    <li class="flex items-center justify-between">
                        <span class="truncate">{{ $post->title }}</span>
                        <a class="text-sm text-blue-600 hover:underline"
                            href="{{ route('posts.edit', $post) }}">Edit</a>
                    </li>
                    @empty
                    <li class="text-gray-500">You haven’t created any posts yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>