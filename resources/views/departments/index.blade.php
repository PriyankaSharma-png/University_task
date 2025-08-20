<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Departments</h2>
    </x-slot>

    <div class="p-6">
        @if (Auth::user()->role === 'uniadmin')
         <a href="{{ route('departments.create') }}"
           class="px-4 py-2 bg-green-600 text-white rounded">+ Add Department</a>
        @endif

        <table class="w-full mt-4 border-collapse border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border px-4 py-2">ID</th>
                    <th class="border px-4 py-2">Name</th>
                    @if (Auth::user()->role === 'superadmin')
                    <th class="border px-4 py-2">University</th>
                    @endif
                    @if (Auth::user()->role === 'uniadmin')
                    <th class="border px-4 py-2">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($departments as $department)
                    <tr>
                        <td class="border px-4 py-2">{{ $department->id }}</td>
                        <td class="border px-4 py-2">{{ $department->name }}</td>
                        @if (Auth::user()->role === 'superadmin')
                        <td class="border px-4 py-2">{{ $department->university->name }}</td>
                        @endif
                        @if (Auth::user()->role === 'uniadmin')
                        <td class="border px-4 py-2">
                            <a href="{{ route('departments.edit', $department) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('departments.destroy', $department) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Are you sure?')"
                                        class="text-red-600 ml-2">Delete</button>
                            </form>
                        </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
