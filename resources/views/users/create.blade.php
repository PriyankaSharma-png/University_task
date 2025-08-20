<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create User
        </h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block mb-1 font-medium">Name</label>
                <input type="text" name="name" class="border w-full p-2 rounded" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Email</label>
                <input type="email" name="email" class="border w-full p-2 rounded" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Password</label>
                <input type="password" name="password" class="border w-full p-2 rounded" required>
            </div>

            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">
                Save
            </button>
        </form>
    </div>
</x-app-layout>
