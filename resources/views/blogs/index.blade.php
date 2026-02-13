@extends('layouts.app')

@section('title', 'All Blogs')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold">All Blogs</h2>
        <a href="{{ route('blogs.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">+ Add Blog</a>
    </div>

    @if($blogs->count())
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="text-left px-4 py-2">Title</th>
                    <th class="text-left px-4 py-2">User</th>
                    <th class="text-left px-4 py-2">Published At</th>
                    <th class="text-left px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($blogs as $blog)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">
                            <a href="{{ route('blogs.show', $blog)}}"
                                class="text-blue-600 hover:underline">
                                    {{ $blog->title }}
                            </a>
                        </td>
                        <td class="px-4 py-2">{{ $blog->user->name }} </td>
                        <td class="px-4 py-2">{{ $blog->published_at ?? 'N/A' }}</td>
                        <td class="px-4 py-2 space-x-2">
                            <a href="{{ route('blogs.edit', $blog->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded">Edit</a>
                            <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">
            {{ $blogs->links() }}
        </div>
    @else
        <p class="text-gray-500 mt-4">No blogs yet. Click "Add Blog" to create one.</p>
    @endif
</div>
@endsection