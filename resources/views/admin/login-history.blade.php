<x-app-layout>

<div class="p-6">

    <h1 class="text-3xl font-bold mb-6">
        Login History
    </h1>

    <table class="w-full border">

        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>IP</th>
            <th>Login Time</th>
        </tr>

        @foreach($logins as $login)

        <tr>
            <td>{{ $login->name }}</td>
            <td>{{ $login->email }}</td>
            <td>{{ $login->role }}</td>
            <td>{{ $login->ip_address }}</td>
            <td>{{ $login->login_time }}</td>
        </tr>

        @endforeach

    </table>

</div>

</x-app-layout>