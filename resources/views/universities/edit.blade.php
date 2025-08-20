<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit University
        </h2>
    </x-slot>

    <div class="p-6">
        <form method="POST" action="{{ route('universities.update', $university->id) }}">
            @csrf
            @method('PUT')

            {{-- University Name --}}
            <div class="mb-4">
                <label>Name</label>
                <input type="text" name="name" class="w-full border rounded p-2"
                       value="{{ old('name', $university->name) }}" required>
            </div>

            {{-- Location --}}
            <div class="mb-4">
                <label>Location</label>
                <input type="text" name="location" class="w-full border rounded p-2"
                       value="{{ old('location', $university->location) }}">
            </div>

            {{-- Admin Email (from users table) --}}
            <div class="mb-4">
                <label>Admin Email</label>
                <input type="email" name="admin_email" class="w-full border rounded p-2"
                       value="{{ old('admin_email', $university->admin->email ?? '') }}">
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn btn-primary mb-3">
                Update
            </button>
        </form>
    </div>
</x-app-layout>
