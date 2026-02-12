@extends('layouts.app')

@section('title', 'Edit Blog')

@section('content')
<div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">Edit Blog</h2>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('blogs.update', $blog->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block font-semibold mb-1">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $blog->title) }}" required
                class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>

        <div>
            <label for="content" class="block font-semibold mb-1">Content</label>
            <textarea id="content" name="content" rows="6" required
                class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('content', $blog->content) }}</textarea>
        </div>

        <div>
            <label for="published_at" class="block font-semibold mb-1">Publish Date</label>
            <input type="date" id="published_at" name="published_at" value="{{ old('published_at', $blog->published_at) }}"
                class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('blogs.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded">Cancel</a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Save</button>
        </div>
    </form>
</div>
@endsection