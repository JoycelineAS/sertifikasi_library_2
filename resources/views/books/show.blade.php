@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="md:flex md:items-center md:justify-between mb-6">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                    {{ $book->title }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">by {{ $book->author }}</p>
            </div>
            <div class="mt-4 flex md:ml-4 md:mt-0">
                <a href="{{ route('books.edit', $book) }}"
                    class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Edit</a>
                <a href="{{ route('catalog.index') }}"
                    class="ml-3 inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Back</a>
            </div>
        </div>

        <!-- Book Details Card -->
        <div class="bg-white shadow overflow-hidden sm:rounded-2xl border border-gray-100 mb-8">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Book Information</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Details and stock information.</p>
            </div>
            <div class="border-t border-gray-100">
                <dl class="divide-y divide-gray-100">
                    <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-900">Publisher</dt>
                        <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $book->publisher }}</dd>
                    </div>
                    <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-900">Total Stock</dt>
                        <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $book->stock }} Copies
                        </dd>
                    </div>
                    <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-900">Available Stock</dt>
                        <dd class="mt-1 text-sm leading-6 sm:col-span-2 sm:mt-0">
                            <span
                                class="{{ ($book->stock - $activeLoans->count()) > 0 ? 'text-green-600 font-medium' : 'text-red-600 font-medium' }}">
                                {{ $book->stock - $activeLoans->count() }} Available
                            </span>
                            <span class="text-gray-400 text-xs ml-2">({{ $activeLoans->count() }} currently on loan)</span>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Active Loans Section -->
        <div class="bg-white shadow overflow-hidden sm:rounded-2xl border border-gray-100">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-100">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Active Loans</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Members currently borrowing this book.</p>
            </div>
            @if($activeLoans->isEmpty())
                <div class="px-4 py-12 text-center text-sm text-gray-500">
                    No active loans for this book.
                </div>
            @else
                <ul role="list" class="divide-y divide-gray-100">
                    @foreach($activeLoans as $loan)
                        <li class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-blue-600">{{ $loan->member->name }}</p>
                                    <p class="truncate text-sm text-gray-500">Borrowed:
                                        {{ \Carbon\Carbon::parse($loan->loan_date)->toFormattedDateString() }}</p>
                                </div>
                                <div class="flex flex-col items-end">
                                    <p class="text-sm text-gray-900">
                                        Due: <span
                                            class="{{ \Carbon\Carbon::parse($loan->due_date)->isPast() ? 'text-red-600 font-bold' : 'text-gray-900' }}">
                                            {{ \Carbon\Carbon::parse($loan->due_date)->toFormattedDateString() }}
                                        </span>
                                    </p>
                                    <form action="{{ route('loans.update', $loan) }}" method="POST" class="mt-1">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-xs text-blue-600 hover:text-blue-800 font-medium">Return
                                            Now</button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection