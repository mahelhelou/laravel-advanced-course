@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-8">
    {{-- Flash Message --}}
    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 flex items-start justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $post->title }}</h1>
            <p class="mt-1 text-sm text-gray-500">
                Created {{ $post->created_at->diffForHumans() }}
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a
                href="{{ route('posts.edit', $post) }}"
                class="rounded-md bg-gray-100 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-200"
            >
                Edit
            </a>

            <form
                action="{{ route('posts.destroy', $post) }}"
                method="post"
                onsubmit="return confirm('Are you sure you want to delete this post? This action cannot be undone.')"
            >
                @csrf
                @method('delete')

                <button
                    type="submit"
                    class="rounded-md bg-red-100 px-3 py-1.5 text-sm font-medium text-red-700 hover:bg-red-200"
                >
                    Delete
                </button>
            </form>
        </div>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <article class="prose max-w-none">
            {!! nl2br(e($post->content)) !!}
        </article>
    </div>

    <div class="mt-6">
        <a
            href="{{ route('posts.index') }}"
            class="text-sm font-medium text-indigo-600 hover:text-indigo-700"
        >
            ← Back to posts
        </a>
    </div>
</div>
@endsection
