@extends('layouts.app')

@section('content')
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Member Management</h1>
            <p class="mt-2 text-sm text-gray-500">Manage library members and their details.</p>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <a href="{{ route('members.trash') }}"
                class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-xl text-gray-700 bg-white hover:bg-gray-50 shadow-sm transition-all duration-200">
                Bin
            </a>
            <a href="{{ route('members.create') }}"
                class="inline-flex items-center justify-center px-4 py-2 border border-blue-600 text-sm font-medium rounded-xl text-blue-600 bg-white hover:bg-blue-50 shadow-sm transition-all duration-200">
                Add Member
            </a>
            <a href="{{ route('catalog.index') }}"
                class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-xl text-white bg-blue-600 hover:bg-blue-700 shadow-sm transition-all duration-200">
                Book Catalog
            </a>
        </div>
    </div>

    @if($members->isEmpty())
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No members found</h3>
            <p class="mt-1 text-sm text-gray-500">Get started by adding a new member.</p>
        </div>
    @else
        <div class="bg-white shadow overflow-hidden sm:rounded-2xl border border-gray-100">
            <ul role="list" class="divide-y divide-gray-200">
                @foreach($members as $member)
                    <li>
                        <div class="block hover:bg-gray-50 transition duration-150 ease-in-out">
                            <div class="px-4 py-4 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1 min-w-0 pr-4">
                                        <a href="{{ route('members.show', $member) }}" class="block focus:outline-none">
                                            <div class="flex text-sm">
                                                <p class="font-medium text-blue-600 truncate">{{ $member->name }}</p>
                                                <p class="ml-1 flex-shrink-0 font-normal text-gray-500">({{ $member->member_id }})
                                                </p>
                                            </div>
                                            <div class="mt-2 flex">
                                                <div class="flex items-center text-sm text-gray-500">
                                                    <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400"
                                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                        <path
                                                            d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                                    </svg>
                                                    <p>{{ $member->email }}</p>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="flex-shrink-0 flex items-center space-x-2">
                                        <a href="{{ route('members.edit', $member) }}"
                                            class="px-3 py-1 bg-white border border-gray-300 text-gray-700 rounded-md text-sm font-medium hover:bg-gray-50 z-10 relative">Edit</a>
                                        <form action="{{ route('members.destroy', $member) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this member?');"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1 bg-red-50 text-red-700 border border-red-100 rounded-md text-sm font-medium hover:bg-red-100 z-10 relative">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection