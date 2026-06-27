<x-app-layout>
<div class="p-6">

    <h1 class="text-2xl font-bold mb-5">Add User</h1>

    <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
        @csrf

        <input type="text" name="name" placeholder="Name"
               class="w-full border p-2">

        <input type="email" name="email" placeholder="Email"
               class="w-full border p-2">

        <input type="password" name="password" placeholder="Password"
               class="w-full border p-2">

        <select name="role" class="w-full border p-2">
            <option value="student">Student</option>
            <option value="teacher">Teacher</option>
            <option value="admin">Admin</option>
        </select>

        <button class="bg-green-500 text-white px-4 py-2 rounded">
            Create User
        </button>
    </form>

</div>
</x-app-layout>