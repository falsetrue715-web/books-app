<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $book->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow p-6 rounded">
                <h3 class="text-2xl font-bold mb-4">{{ $book->title }}</h3>

                <p><strong>Author:</strong> {{ $book->author }}</p>
                <p><strong>Year:</strong> {{ $book->published_year }}</p>
                <p><strong>Genre:</strong> {{ $book->genre->name ?? '-' }}</p>
                <p class="mt-4"><strong>Synopsis:</strong> <br> {{ $book->synopsis }}</p>

                @if ($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}" class="mt-4 w-48">
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
