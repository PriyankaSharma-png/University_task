<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add University
        </h2>
    </x-slot>

    <div class="p-6">
       <form action="{{ route('universities.store') }}" method="POST">
            @csrf
            <label>University Name</label>
            <input type="text" name="name" required>

            <label>Location</label>
            <input type="text" name="location">

            <h3>University Admin Info</h3>
            <label>Admin Name</label>
            <input type="text" name="admin_name" required>

            <label>Admin Email</label>
            <input type="email" name="admin_email" required>

            <label>Admin Password</label>
            <input type="password" name="admin_password" required>

            <button type="submit">Create</button>
        </form>

    </div>
</x-app-layout>
