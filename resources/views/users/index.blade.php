<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Users
        </h2>
    </x-slot>

    <div class="p-6">
        @if(Auth::user()->role !== 'superadmin')
            <a href="{{ route('users.create') }}" class="px-4 py-2 bg-green-600 text-white rounded mb-4 inline-block">
                Add User
            </a>
        @endif

        <table class="w-full border mt-4">
            <thead>
                <tr>
                    <th class="border px-4 py-2">Name</th>
                    <th class="border px-4 py-2">Email</th>
                    <th class="border px-4 py-2">Role</th>
                    @if(Auth::user()->role !== 'superadmin')
                        <th class="border px-4 py-2">Action</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td class="border px-4 py-2">{{ $user->name }}</td>
                        <td class="border px-4 py-2">{{ $user->email }}</td>
                        <td class="border px-4 py-2">{{ $user->role }}</td>

                        @if(Auth::user()->role !== 'superadmin')
                            <td class="border px-4 py-2">
                                <a href="{{ route('users.edit', $user->id) }}" class="">Edit</a>
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1 bg-red-500 text-white rounded">Delete</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
