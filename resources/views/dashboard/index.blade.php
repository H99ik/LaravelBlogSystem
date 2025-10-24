<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Dashboard</h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto space-y-6">
        {{-- Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white shadow rounded p-4">
                <p class="text-sm text-gray-500">All Posts</p>
                <p class="text-2xl font-bold">{{ $counts['posts'] ?? 0 }}</p>
            </div>
            <div class="bg-white shadow rounded p-4">
                <p class="text-sm text-gray-500">My Posts</p>
                <p class="text-2xl font-bold">{{ $counts['my_posts'] ?? 0 }}</p>
            </div>
            @if ($isAdmin)
            <div class="bg-white shadow rounded p-4">
                <p class="text-sm text-gray-500">Users</p>
                <p class="text-2xl font-bold">{{ $counts['users'] ?? 0 }}</p>
            </div>
            @endif
        </div>

        {{-- Quick links depending on role --}}
        <div class="bg-white shadow rounded p-4">
            <h3 class="font-semibold mb-2">Quick Links</h3>
            <ul class="list-disc pl-5 space-y-2">
                <li><a class="text-blue-600 hover:underline" href="{{ route('posts.create') }}">New Post</a></li>
                <li><a class="text-blue-600 hover:underline" href="{{ route('posts.index') }}">My Posts</a></li>

                @if ($isAdmin || $isEditor)
                <li><a class="text-blue-600 hover:underline" href="{{ route('categories.index') }}">Manage
                        Categories</a></li>
                <li><a class="text-blue-600 hover:underline" href="{{ route('tags.index') }}">Manage Tags</a></li>
                @endif

                @if ($isAdmin)
                <li><a class="text-blue-600 hover:underline" href="{{ route('dashboard.admin') }}">Admin Dashboard</a>
                </li>
                @elseif ($isEditor)
                <li><a class="text-blue-600 hover:underline" href="{{ route('dashboard.editor') }}">Editor Dashboard</a>
                </li>
                @else
                <li><a class="text-blue-600 hover:underline" href="{{ route('dashboard.user') }}">User Dashboard</a>
                </li>
                @endif
            </ul>
        </div>

        {{-- Recent posts --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white shadow rounded p-4">
                <h3 class="font-semibold mb-2">Recent Posts (All)</h3>
                <ul class="space-y-2">
                    @forelse ($recentAll ?? [] as $post)
                    <li class="truncate">{{ $post->title }}</li>
                    @empty
                    <li class="text-gray-500">No posts yet.</li>
                    @endforelse
                </ul>
            </div>

            <div class="bg-white shadow rounded p-4">
                <h3 class="font-semibold mb-2">My Recent Posts</h3>
                <ul class="space-y-2">
                    @forelse ($recentMine ?? [] as $post)
                    <li class="truncate">{{ $post->title }}</li>
                    @empty
                    <li class="text-gray-500">You haven’t created any posts yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>