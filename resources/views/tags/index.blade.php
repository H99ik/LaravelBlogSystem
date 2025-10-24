@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Tags</h1>
        <a href="{{ route('tags.create') }}"
            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-400">
            Add Tag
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
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3 w-56">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tags as $tag)
                <tr class="border-t">
                    <td class="px-4 py-3">{{ $tag->id }}</td>
                    <td class="px-4 py-3">{{ $tag->name }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $tag->slug }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-4">
                            <a href="{{ route('tags.edit', $tag) }}"
                                class="px-3 py-1 text-sm bg-yellow-500 text-white rounded hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                                Edit
                            </a>
                            <form action="{{ route('tags.destroy', $tag) }}" method="POST"
                                onsubmit="return confirm('Delete this tag?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1 text-sm bg-red-600 text-white rounded hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-400">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-6 text-center text-gray-500">No tags yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $tags->links() }}
    </div>
</div>
@endsection