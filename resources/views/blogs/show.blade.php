@extends('layouts.app')

@section('title', $blog->title)

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow rounded p-6">

    <h1 class="text-3xl font-bold mb-4">
        {{ $blog->title }}
    </h1>

    <div class="text-gray-500 text-sm mb-6">
        Published:
        {{ $blog->published_at ?? 'Draft' }}
    </div>

    <div class="prose max-w-none mb-6">
        {{ $blog->content }}
    </div>

    <div class="flex gap-3">
        <a href="{{ route('blogs.index') }}"
           class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
            Back
        </a>

        <a href="{{ route('blogs.edit', $blog) }}"
           class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
            Edit
        </a>
    </div>

    <p class="text-gray-500 text-sm">
        Author: {{ $blog->user->name }}
    </p>

</div>
@endsection
