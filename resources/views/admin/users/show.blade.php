@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">User Details</h1>
            <p class="text-gray-600 mt-2">View user information</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">ID</label>
                    <p class="text-lg text-gray-900">{{ $user->id }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                    <p class="text-lg text-gray-900">{{ $user->name }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <p class="text-lg text-gray-900">{{ $user->email }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                    <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $user->role === 'admin' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Verified</label>
                    <p class="text-lg text-gray-900">
                        @if($user->email_verified_at)
                            <span class="text-green-600">✓ Verified on {{ $user->email_verified_at->format('Y-m-d H:i:s') }}</span>
                        @else
                            <span class="text-red-600">✗ Not verified</span>
                        @endif
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Created At</label>
                    <p class="text-lg text-gray-900">{{ $user->created_at->format('Y-m-d H:i:s') }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Last Updated</label>
                    <p class="text-lg text-gray-900">{{ $user->updated_at->format('Y-m-d H:i:s') }}</p>
                </div>
            </div>

            <div class="flex space-x-4 mt-8">
                <a href="{{ route('admin.users.edit', $user) }}" 
                   class="bg-indigo-500 hover:bg-indigo-600 text-white px-6 py-2 rounded-md transition duration-200 font-medium">
                    Edit User
                </a>
                <a href="{{ route('admin.users.index') }}" 
                   class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-2 rounded-md transition duration-200 font-medium">
                    Back to Users
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
