@extends('layouts.app')

@section('content')
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Loan Management</h1>
            <p class="mt-2 text-sm text-gray-500">Track active loans and view history.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('loans.create') }}"
                class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-xl text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition-all duration-200">
                New Loan
            </a>
        </div>
    </div>

    <!-- Tabs -->
    <div x-data="{ tab: 'active' }" class="space-y-6">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                <button @click="tab = 'active'"
                    :class="{ 'border-blue-500 text-blue-600': tab === 'active', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'active' }"
                    class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Active Loans <span
                        class="ml-2 py-0.5 px-2.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">{{ $activeLoans->count() }}</span>
                </button>
                <button @click="tab = 'history'"
                    :class="{ 'border-blue-500 text-blue-600': tab === 'history', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'history' }"
                    class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Loan History
                </button>
            </nav>
        </div>

        <!-- Active Loans Tab -->
        <div x-show="tab === 'active'" class="bg-white shadow overflow-hidden sm:rounded-2xl border border-gray-100">
            @if($activeLoans->isEmpty())
                <div class="text-center py-12">
                    <p class="text-sm text-gray-500">No active loans.</p>
                </div>
            @else
                <ul role="list" class="divide-y divide-gray-200">
                    @foreach($activeLoans as $loan)
                        <li class="px-4 py-4 sm:px-6 hover:bg-gray-50 transition-colors duration-150">
                            <div class="flex items-center justify-between">
                                <div class="flex flex-col">
                                    <p class="text-sm font-medium text-blue-600 truncate">{{ $loan->book->title }}</p>
                                    <p class="mt-1 text-sm text-gray-500">Borrowed by <span
                                            class="font-medium text-gray-900">{{ $loan->member->name }}</span></p>
                                    <div class="mt-2 flex items-center text-xs text-gray-500">
                                        <span class="mr-3">Loaned:
                                            {{ \Carbon\Carbon::parse($loan->loan_date)->toFormattedDateString() }}</span>
                                        <span
                                            class="{{ \Carbon\Carbon::parse($loan->due_date)->isPast() ? 'text-red-600 font-medium' : '' }}">
                                            Due: {{ \Carbon\Carbon::parse($loan->due_date)->toFormattedDateString() }}
                                        </span>
                                    </div>
                                </div>
                                <div>
                                    <form action="{{ route('loans.update', $loan) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                            class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-lg text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                                            Return Book
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- History Tab -->
        <div x-show="tab === 'history'" class="bg-white shadow overflow-hidden sm:rounded-2xl border border-gray-100"
            style="display: none;">
            @if($returnedLoans->isEmpty())
                <div class="text-center py-12">
                    <p class="text-sm text-gray-500">No loan history.</p>
                </div>
            @else
                <ul role="list" class="divide-y divide-gray-200">
                    @foreach($returnedLoans as $loan)
                        <li class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $loan->book->title }}</p>
                                    <p class="mt-1 text-sm text-gray-500">Returned by {{ $loan->member->name }}</p>
                                    <p class="mt-1 text-xs text-gray-400">Returned on
                                        {{ \Carbon\Carbon::parse($loan->returned_at)->toFormattedDateString() }}</p>
                                </div>
                                <div>
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Returned
                                    </span>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <!-- Alpine.js for Tabs -->
    <script src="//unpkg.com/alpinejs" defer></script>
@endsection