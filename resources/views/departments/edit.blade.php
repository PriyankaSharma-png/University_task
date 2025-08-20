<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Edit Department</h2>
    </x-slot>

    <div class="p-6">
        <form method="POST" action="{{ route('departments.update', $department) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label>Name</label>
                <input type="text" name="name" class="w-full border rounded p-2"
                       value="{{ $department->name }}" required>
            </div>

            <div class="mb-4">
                <label>University</label>
                <select name="university_id" class="w-full border rounded p-2">
                    @foreach($universities as $university)
                        <option value="{{ $university->id }}"
                            @if($department->university_id == $university->id) selected @endif>
                            {{ $university->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
        </form>
    </div>
</x-app-layout>
