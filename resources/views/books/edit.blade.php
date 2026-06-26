<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Book') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-4 text-sm text-red-600">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('books.update', $book->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700">Title</label>
                    <input type="text" name="title" class="mt-1 block w-full border rounded p-2" value="{{ old('title', $book->title) }}">
                </div>

                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700">Author</label>
                    <input type="text" name="author" class="mt-1 block w-full border rounded p-2" value="{{ old('author', $book->author) }}">
                </div>

                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700">Published Year</label>
                    <input type="text" name="published_year" class="mt-1 block w-full border rounded p-2" value="{{ old('published_year', $book->published_year) }}">
                </div>

                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700">Genre</label>
                    <select name="genre_id" class="mt-1 block w-full border rounded p-2">
                        @foreach ($genres as $genre)
                            <option value="{{ $genre->id }}" {{ $book->genre_id == $genre->id ? 'selected' : '' }}>
                                {{ $genre->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700">Synopsis</label>
                    <textarea name="synopsis" class="mt-1 block w-full border rounded p-2">{{ old('synopsis', $book->synopsis) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700">Cover Image</label>
                    <input type="file" name="cover_image" class="mt-1 block w-full">
                    @if ($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" class="mt-2 w-32">
                    @endif
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Update Book
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
