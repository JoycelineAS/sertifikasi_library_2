@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="md:flex md:items-center md:justify-between mb-6">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                {{ $member->name }}
            </h2>
            <p class="mt-1 text-sm text-gray-500">Member ID: {{ $member->member_id }}</p>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0">
            <a href="{{ route('members.edit', $member) }}" class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Edit</a>
            <a href="{{ route('members.index') }}" class="ml-3 inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Back</a>
        </div>
    </div>

    <!-- Member Details Card -->
    <div class="bg-white shadow overflow-hidden sm:rounded-2xl border border-gray-100 mb-8">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-base font-semibold leading-6 text-gray-900">Member Profile</h3>
        </div>
        <div class="border-t border-gray-100">
            <dl class="divide-y divide-gray-100">
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-900">Email Address</dt>
                    <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $member->email }}</dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-900">Joined Date</dt>
                    <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $member->created_at->toFormattedDateString() }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <!-- Loan History Section -->
    <div class="bg-white shadow overflow-hidden sm:rounded-2xl border border-gray-100">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-100">
            <h3 class="text-base font-semibold leading-6 text-gray-900">Loan History</h3>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">Currently borrowed and returned books.</p>
        </div>
        @if($loans->isEmpty())
            <div class="px-4 py-12 text-center text-sm text-gray-500">
                No active or past loans.
            </div>
        @else
            <ul role="list" class="divide-y divide-gray-100">
                @foreach($loans as $loan)
                    <li class="px-4 py-4 sm:px-6 hover:bg-gray-50 transition ease-in-out duration-150">
                        <div class="flex items-center justify-between">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-blue-600">{{ $loan->book->title }}</p>
                                <div class="mt-1 flex items-center gap-2">
                                    <p class="text-xs text-gray-500">Loaned: {{ \Carbon\Carbon::parse($loan->loan_date)->toFormattedDateString() }}</p>
                                    @if($loan->returned_at)
                                        <span class="inline-flex items-center rounded-full bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Returned {{ \Carbon\Carbon::parse($loan->returned_at)->toFormattedDateString() }}</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-800 ring-1 ring-inset ring-yellow-600/20">Active</span>
                                    @endif
                                </div>
                            </div>
                            <div class="flex flex-col items-end">
                                <p class="text-sm text-gray-900">
                                    Due: <span class="{{ is_null($loan->returned_at) && \Carbon\Carbon::parse($loan->due_date)->isPast() ? 'text-red-600 font-bold' : 'text-gray-900' }}">
                                        {{ \Carbon\Carbon::parse($loan->due_date)->toFormattedDateString() }}
                                    </span>
                                </p>
                                @if(is_null($loan->returned_at))
                                    <form action="{{ route('loans.update', $loan) }}" method="POST" class="mt-1">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-xs text-blue-600 hover:text-blue-800 font-medium">Return Book</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection
