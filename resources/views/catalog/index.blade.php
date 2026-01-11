@extends('layouts.app')

@section('content')
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Book Catalog</h1>
            <p class="mt-2 text-sm text-gray-500">A sophisticated collection of available resources.</p>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <a href="{{ route('books.trash') }}"
                class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-xl text-gray-700 bg-white hover:bg-gray-50 shadow-sm transition-all duration-200">
                Bin
            </a>
            <a href="{{ route('books.create') }}"
                class="inline-flex items-center justify-center px-4 py-2 border border-blue-600 text-sm font-medium rounded-xl text-blue-600 bg-white hover:bg-blue-50 shadow-sm transition-all duration-200">
                Add Book
            </a>
            <a href="{{ route('loans.index') }}"
                class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-xl text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition-all duration-200">
                Manage Loans
            </a>
        </div>
    </div>

    @if($books->isEmpty())
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No books available</h3>
            <p class="mt-1 text-sm text-gray-500">Get started by adding some books to the database.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($books as $book)
                <div
                    class="group relative bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow duration-300 border border-gray-100 overflow-hidden flex flex-col h-full">
                    <div class="p-6 flex-grow relative">
                        <a href="{{ route('books.show', $book) }}" class="block focus:outline-none">
                            <h3
                                class="text-lg font-semibold text-gray-900 group-hover:text-blue-600 transition-colors duration-200">
                                {{ $book->title }}
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">{{ $book->author }}</p>

                            <div class="mt-6 flex items-center justify-between text-xs text-gray-500">
                                <span class="bg-gray-50 px-2 py-1 rounded-md border border-gray-100">{{ $book->publisher }}</span>
                                <span
                                    class="{{ $book->stock > 0 ? 'text-green-600 bg-green-50 border-green-100' : 'text-red-600 bg-red-50 border-red-100' }} px-2 py-1 rounded-md border text-xs font-medium">
                                    {{ $book->stock }} in stock
                                </span>
                            </div>
                        </a>
                    </div>
                    <div class="bg-gray-50 px-6 py-3 border-t border-gray-100 flex items-center justify-between z-10">
                        <a href="{{ route('books.edit', $book) }}"
                            class="text-sm font-medium text-blue-600 hover:text-blue-500">Edit</a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this book?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-sm font-medium text-red-600 hover:text-red-500 bg-transparent border-0 cursor-pointer">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection