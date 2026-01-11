@extends('layouts.app')

@section('content')
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Recycle Bin (Members)</h1>
            <p class="mt-2 text-sm text-gray-500">Restore or permanently delete removed members.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('members.index') }}"
                class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-xl text-gray-700 bg-white hover:bg-gray-50">
                Back to Members
            </a>
        </div>
    </div>

    @if($members->isEmpty())
        <div class="text-center py-12">
            <h3 class="mt-2 text-sm font-medium text-gray-900">Bin is empty</h3>
            <p class="mt-1 text-sm text-gray-500">No members found in the trash.</p>
        </div>
    @else
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <ul role="list" class="divide-y divide-gray-200">
                @foreach($members as $member)
                    <li class="px-4 py-4 sm:px-6">
                        <div class="flex items-center justify-between">
                            <div class="text-sm font-medium text-gray-900 truncate">
                                {{ $member->name }} <span class="text-gray-500 font-normal">({{ $member->member_id }})</span>
                            </div>
                            <div class="ml-2 flex-shrink-0 flex items-center space-x-2">
                                <form action="{{ route('members.restore', $member->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="px-3 py-1 bg-green-100 text-green-800 rounded-md text-sm font-medium hover:bg-green-200">
                                        Restore
                                    </button>
                                </form>
                                <form action="{{ route('members.forceDelete', $member->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Are you sure? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1 bg-red-100 text-red-800 rounded-md text-sm font-medium hover:bg-red-200">
                                        Delete Forever
                                    </button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection