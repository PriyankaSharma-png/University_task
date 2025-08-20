<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Create Department</h2>
    </x-slot>

    <div class="p-6">
        <form method="POST" action="{{ route('departments.store') }}">
            @csrf
            <div class="mb-4">
                <label>Name</label>
                <input type="text" name="name" class="w-full border rounded p-2" required>
            </div>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
        </form>
    </div>
</x-app-layout>
