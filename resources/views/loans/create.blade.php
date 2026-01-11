@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="md:flex md:items-center md:justify-between mb-8">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                    New Loan
                </h2>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <form action="{{ route('loans.store') }}" method="POST" class="p-8 space-y-6">
                @csrf

                <!-- Member Selection -->
                <div>
                    <label for="member_id" class="block text-sm font-medium text-gray-700">Select Member</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <select id="member_id" name="member_id"
                            class="block w-full rounded-xl border-gray-300 py-3 pl-3 pr-10 text-base focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm bg-gray-50/50">
                            <option value="">-- Choose a Member --</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->name }} ({{ $member->member_id }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('member_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Book Selection -->
                <div>
                    <label for="book_id" class="block text-sm font-medium text-gray-700">Select Book</label>
                    <div class="mt-1">
                        <select id="book_id" name="book_id"
                            class="block w-full rounded-xl border-gray-300 py-3 pl-3 pr-10 text-base focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm bg-gray-50/50">
                            <option value="">-- Choose a Book --</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                    {{ $book->title }} ({{ $book->stock }} available)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('book_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Loan Date -->
                <div>
                    <label for="loan_date" class="block text-sm font-medium text-gray-700">Loan Date</label>
                    <div class="mt-1">
                        <input type="date" name="loan_date" id="loan_date" value="{{ old('loan_date', date('Y-m-d')) }}"
                            class="block w-full rounded-xl border-gray-300 py-3 text-base focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm bg-gray-50/50">
                    </div>
                    @error('loan_date')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4 flex items-center justify-end space-x-3">
                    <a href="{{ route('catalog.index') }}"
                        class="rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex justify-center rounded-xl border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200">
                        Create Loan Record
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection