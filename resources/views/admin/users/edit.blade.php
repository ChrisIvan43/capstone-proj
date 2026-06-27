<x-app-layout>
<div class="p-6">

    <h1 class="text-2xl font-bold mb-5">Edit User</h1>

    <form method="POST"
          action="{{ route('admin.users.update', $user) }}"
          class="space-y-4">

        @csrf
        @method('PUT')

        <input type="text" name="name"
               value="{{ $user->name }}"
               class="w-full border p-2">

        <input type="email" name="email"
               value="{{ $user->email }}"
               class="w-full border p-2">

        <select name="role" class="w-full border p-2">

            <option value="student" {{ $user->role == 'student' ? 'selected' : '' }}>
                Student
            </option>

            <option value="teacher" {{ $user->role == 'teacher' ? 'selected' : '' }}>
                Teacher
            </option>

            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>
                Admin
            </option>

        </select>

        <button class="bg-blue-500 text-white px-4 py-2 rounded">
            Update User
        </button>

    </form>

</div>
</x-app-layout>