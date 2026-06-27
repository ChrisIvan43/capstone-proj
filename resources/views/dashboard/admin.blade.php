<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyCraft Admin Dashboard</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-slate-950 text-white">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 border-r border-slate-800">

        <div class="p-6 border-b border-slate-800">
            <h1 class="text-2xl font-bold text-blue-500">
                StudyCraft
            </h1>

            <p class="text-sm text-slate-400">
                Admin Panel
            </p>
        </div>

        <nav class="p-4 space-y-2">

            <a href="{{ route('admin.dashboard') }}"
               class="block px-4 py-3 rounded-lg bg-blue-600 hover:bg-blue-700">
                📊 Dashboard
            </a>

            <a href="{{ route('admin.users') }}"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                👥 User Management
            </a>

            <a href="{{ route('admin.activity') }}"
              class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                📋 Activity Logs
            </a>

            <a href="#"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                📈 Analytics
            </a>

            <a href="#"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                📚 Courses
            </a>

            <a href="#"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                📝 Quizzes
            </a>

            <a href="#"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                🃏 Flashcards
            </a>

            <a href="#"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                🔔 Notifications
            </a>

            <a href="{{ route('profile.edit') }}"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                👤 Profile
            </a>

        </nav>

    </aside>

    <!-- Main Content -->
    <main class="flex-1">

        <!-- Topbar -->
        <div class="bg-slate-900 border-b border-slate-800 px-8 py-4 flex justify-between items-center">

            <div>
                <h2 class="text-xl font-bold">
                    Administrator Dashboard
                </h2>
            </div>

            <div class="flex items-center gap-4">

                <span class="text-slate-300">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        class="bg-red-600 px-4 py-2 rounded-lg hover:bg-red-700">
                        Logout
                    </button>
                </form>

            </div>

        </div>

        <!-- Content -->
        <div class="p-8">

            <!-- Welcome -->
            <div class="mb-8">

                <h1 class="text-3xl font-bold">
                    Welcome Admin,
                    {{ auth()->user()->name }}
                </h1>

                <p class="text-slate-400 mt-2">
                    Manage users, monitor system activity, and view analytics.
                </p>

            </div>

            <!-- Stats -->
            <div class="grid md:grid-cols-4 gap-6 mb-8">

                <div class="bg-slate-900 rounded-xl p-6">
                    <h3 class="text-slate-400">
                        Total Users
                    </h3>

                    <p class="text-3xl font-bold mt-2">
                        {{ $totalUsers ?? 0 }}
                    </p>
                </div>

                <div class="bg-slate-900 rounded-xl p-6">
                    <h3 class="text-slate-400">
                        Students
                    </h3>

                    <p class="text-3xl font-bold mt-2 text-blue-400">
                        {{ $students ?? 0 }}
                    </p>
                </div>

                <div class="bg-slate-900 rounded-xl p-6">
                    <h3 class="text-slate-400">
                        Teachers
                    </h3>

                    <p class="text-3xl font-bold mt-2 text-green-400">
                        {{ $teachers ?? 0 }}
                    </p>
                </div>

                <div class="bg-slate-900 rounded-xl p-6">
                    <h3 class="text-slate-400">
                        Admins
                    </h3>

                    <p class="text-3xl font-bold mt-2 text-red-400">
                        {{ $admins ?? 0 }}
                    </p>
                </div>

            </div>

            <div class="bg-slate-900 rounded-xl p-6 mb-8">

    <h2 class="text-xl font-bold mb-4">
        Monthly Growth
    </h2>

    <div class="grid grid-cols-3 gap-4">

        <div class="bg-slate-800 p-4 rounded-lg">
            <p class="text-slate-400">
                Students
            </p>

            <p class="text-2xl font-bold">
                {{ $students }}
            </p>
        </div>

        <div class="bg-slate-800 p-4 rounded-lg">
            <p class="text-slate-400">
                Teachers
            </p>

            <p class="text-2xl font-bold">
                {{ $teachers }}
            </p>
        </div>

        <div class="bg-slate-800 p-4 rounded-lg">
            <p class="text-slate-400">
                Admins
            </p>

            <p class="text-2xl font-bold">
                {{ $admins }}
            </p>
        </div>

    </div>

</div>

            <div class="grid md:grid-cols-3 gap-6 mb-8">

            <div class="bg-slate-900 rounded-xl p-6">
                <h3 class="text-slate-400">
                    Database Status
                </h3>

                <p class="text-green-400 text-3xl font-bold mt-2">
                    {{ $databaseStatus }}
                </p>
            </div>

            <div class="bg-slate-900 rounded-xl p-6">
                <h3 class="text-slate-400">
                    Storage Used
                </h3>

                <p class="text-yellow-400 text-3xl font-bold mt-2">
                    {{ $storageUsed }} GB
                </p>
            </div>

            <div class="bg-slate-900 rounded-xl p-6">
                <h3 class="text-slate-400">
                    Total Disk
                </h3>

                <p class="text-blue-400 text-3xl font-bold mt-2">
                    {{ $diskTotal }} GB
                </p>
            </div>

            </div>

            <!-- Analytics -->
            <div class="grid md:grid-cols-2 gap-6 mb-8">

                <div class="bg-slate-900 rounded-xl p-6">

                    <h2 class="text-xl font-bold mb-4">
                        User Registration Trend
                    </h2>

                    <div class="h-64 flex items-center justify-center text-slate-500">
                        <canvas id="userGrowthChart"></canvas>
                    </div>

                </div>

                <div class="bg-slate-900 rounded-xl p-6">

                    <h2 class="text-xl font-bold mb-4">
                        Role Distribution
                    </h2>

                    <div class="h-64 flex items-center justify-center text-slate-500">
                       <canvas id="roleChart"></canvas>
                    </div>

                </div>

            </div>

            <!-- Recent Users -->
            <div class="bg-slate-900 rounded-xl p-6">

                <h2 class="text-xl font-bold mb-4">
                    Recent Registered Users
                </h2>

                <table class="w-full">

                    <thead>
                    <tr class="border-b border-slate-700 text-slate-400">
                        <th class="text-left py-3">Name</th>
                        <th class="text-left py-3">Email</th>
                        <th class="text-left py-3">Role</th>
                    </tr>
                    </thead>

                    <tbody>

                    @foreach($recentUsers ?? [] as $user)

                    <tr class="border-b border-slate-800">

                        <td class="py-3">
                            {{ $user->name }}
                        </td>

                        <td>
                            {{ $user->email }}
                        </td>

                        <td>
                            {{ ucfirst($user->role) }}
                        </td>

                    </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>
            <!-- Recent Activities -->

            <div class="bg-slate-900 rounded-xl p-6 mt-8">

                <h2 class="text-xl font-bold mb-4">
                    Recent Activities
                </h2>

                @forelse($recentLogs as $log)

                    <div class="border-b border-slate-800 py-3">

                        <div class="font-semibold">
                            {{ $log->user }}
                        </div>

                        <div class="text-slate-400 text-sm">
                            {{ $log->action }}
                        </div>

                        <div class="text-xs text-slate-500">
                            {{ $log->created_at->diffForHumans() }}
                        </div>

                    </div>

                @empty

                    <p class="text-slate-400">
                        No activities yet.
                    </p>

                @endforelse

            </div>

        </div>

    </main>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const growthCtx = document.getElementById('userGrowthChart');

new Chart(growthCtx, {

    type: 'line',

    data: {

        labels: @json($chartLabels),

        datasets: [{
            label: 'New Users',
            data: @json($monthlyUsers),
            tension: 0.4
        }]
    }

});

const roleCtx =
document.getElementById('roleChart');

new Chart(roleCtx, {

    type: 'pie',

    data: {

        labels: [
            'Students',
            'Teachers',
            'Admins'
        ],

        datasets: [{
            data: [
                {{ $students }},
                {{ $teachers }},
                {{ $admins }}
            ]
        }]
    }

});

</script>
</body>
</html>