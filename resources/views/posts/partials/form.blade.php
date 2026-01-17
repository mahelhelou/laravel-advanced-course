@csrf

@if(isset($post))
    @method('put')
@endif

<div class="space-y-6">
    {{-- Title --}}
    <div>
        <label for="title" class="block text-sm font-medium text-gray-700">
            Title
        </label>
        <input
            type="text"
            name="title"
            id="title"
            value="{{ old('title', $post->title ?? '') }}"
            required
            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
        @error('title')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Content --}}
    <div>
        <label for="content" class="block text-sm font-medium text-gray-700">
            Content
        </label>
        <textarea
            name="content"
            id="content"
            rows="6"
            required
            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >{{ old('content', $post->content ?? '') }}</textarea>
        @error('content')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Actions --}}
    <div class="flex items-center gap-3">
        <button
            type="submit"
            class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
        >
            {{ isset($post) ? 'Update Post' : 'Create Post' }}
        </button>

        <a
            href="{{ route('posts.index') }}"
            class="text-sm font-medium text-gray-600 hover:text-gray-900"
        >
            Cancel
        </a>
    </div>
</div>
