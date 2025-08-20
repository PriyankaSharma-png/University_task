<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit User Role
        </h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1 font-medium">Assign Role</label>
                <select name="role" class="border w-full p-2 rounded">
                    <option value="student" @if($user->role === 'student') selected @endif>Student</option>
                    <option value="faculty" @if($user->role === 'faculty') selected @endif>Faculty</option>
                </select>
            </div>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
        </form>
    </div>
</x-app-layout>
