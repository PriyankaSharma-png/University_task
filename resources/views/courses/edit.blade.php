<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Course</h2>
    </x-slot>

    <div class="p-6">
        <form method="POST" action="{{ route('courses.update', $course) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label>Course Name</label>
                <input type="text" name="name" class="w-full border rounded p-2" value="{{ $course->name }}" required>
            </div>

            <div class="mb-4">
                <label>Department</label>
                <select name="department_id" class="w-full border rounded p-2" required>
                    @foreach ($departments as $dept)
                        <option value="{{ $dept->id }}" {{ $course->department_id == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
        </form>
    </div>
</x-app-layout>
