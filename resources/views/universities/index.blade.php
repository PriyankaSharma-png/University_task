{{-- <x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold">Universities</h1>
    </x-slot>

    <div class="container mx-auto">
        <a href="{{ route('universities.create') }}" class="btn btn-primary mb-3">+ Add University</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Admin</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($universities as $uni)
                <tr>
                    <td>{{ $uni->name }}</td>
                    <td>{{ $uni->location }}</td>
                    <td>{{ $uni->admin->name ?? 'Not Assigned' }}</td>
                    <td>
                        <a href="{{ route('universities.edit', $uni->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('universities.destroy', $uni->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No universities found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout> --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Universities
        </h2>
    </x-slot>
 <a href="{{ route('universities.create') }}" class="btn btn-primary mb-3">+ Add University</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
    <div class="p-6">
        <table class="w-full mt-6 border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-4 py-2 border">#</th>
                    <th class="px-4 py-2 border">Name</th>
                    <th class="px-4 py-2 border">Location</th>
                    <th class="px-4 py-2 border">Email</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($universities as $uni)
                    <tr>
                        <td class="px-4 py-2 border">{{ $uni->id }}</td>
                        <td class="px-4 py-2 border">{{ $uni->name }}</td>
                        <td class="px-4 py-2 border">{{ $uni->location }}</td>
                        <td class="px-4 py-2 border">{{ $uni->admin->email }}</td>
                        <td class="px-4 py-2 border">
                            <a href="{{ route('universities.edit', $uni) }}" class="text-blue-600">Edit</a> |
                            <form action="{{ route('universities.destroy', $uni) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete this university?')" class="text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>

