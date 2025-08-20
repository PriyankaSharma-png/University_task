<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Courses</h2>
    </x-slot>

    <div class="p-6">
        @if (session('success'))
            <div class="bg-green-200 text-green-800 p-2 mb-4 rounded">{{ session('success') }}</div>
        @endif

        @if (Auth::user()->role !== 'superadmin')
            <a href="{{ route('courses.create') }}" class="px-4 py-2 bg-green-600 text-white rounded">+ Add Course</a>
        @endif

        <table class="w-full mt-4 border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 border">ID</th>
                    <th class="p-2 border">Course Name</th>
                    <th class="p-2 border">Department</th>
                    @if (Auth::user()->role === 'superadmin')
                        <th class="p-2 border">University</th>
                    @endif
                    @if (Auth::user()->role !== 'superadmin')
                        <th class="p-2 border">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($courses as $course)
                    <tr>
                        <td class="p-2 border">{{ $course->id }}</td>
                        <td class="p-2 border">{{ $course->name }}</td>
                        <td class="p-2 border">{{ $course->department->name }}</td>
                        @if (Auth::user()->role === 'superadmin')
                            <td class="p-2 border">{{ $course->department->university->name ?? '-' }}</td>
                        @endif
                        @if (Auth::user()->role !== 'superadmin')
                            <td class="p-2 border">
                                <a href="{{ route('courses.edit', $course) }}" class="px-3 py-1 bg-blue-600 text-white rounded">Edit</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this course?')" class="px-3 py-1 bg-red-600 text-white rounded">Delete</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
