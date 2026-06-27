<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyCraft Student Dashboard</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <script src="https://cdn.tailwindcss.com"></script>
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
                Student Portal
            </p>
        </div>

        <nav class="p-4 space-y-2">

            <a href="#"
               class="block px-4 py-3 rounded-lg bg-blue-600 hover:bg-blue-700">
                🏠 Dashboard
            </a>

            <a href="#"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                📚 My Courses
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
                📈 Progress
            </a>

            <a href="#"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                🏆 Achievements
            </a>

            <a href="{{ route('profile.edit') }}"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                👤 Profile
            </a>

            <a href="#"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                ⚙ Settings
            </a>

        </nav>

    </aside>

    <!-- Main Content -->
    <main class="flex-1">

        <!-- Topbar -->
        <div class="bg-slate-900 border-b border-slate-800 px-8 py-4 flex justify-between items-center">

            <div>
                <h2 class="text-xl font-bold">
                    Student Dashboard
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
                    Welcome Back,
                    {{ auth()->user()->name }}
                </h1>

                <p class="text-slate-400 mt-2">
                    Continue your learning journey today.
                </p>
            </div>

            <!-- Stats Cards -->
            <div class="grid md:grid-cols-4 gap-6 mb-8">

                <div class="bg-slate-900 rounded-xl p-6">
                    <h3 class="text-slate-400">
                        Courses
                    </h3>
                    <p class="text-3xl font-bold mt-2">
                        5
                    </p>
                </div>

                <div class="bg-slate-900 rounded-xl p-6">
                    <h3 class="text-slate-400">
                        Quizzes Taken
                    </h3>
                    <p class="text-3xl font-bold mt-2">
                        32
                    </p>
                </div>

                <div class="bg-slate-900 rounded-xl p-6">
                    <h3 class="text-slate-400">
                        Flashcards
                    </h3>
                    <p class="text-3xl font-bold mt-2">
                        120
                    </p>
                </div>

                <div class="bg-slate-900 rounded-xl p-6">
                    <h3 class="text-slate-400">
                        Average Score
                    </h3>
                    <p class="text-3xl font-bold mt-2 text-green-400">
                        88%
                    </p>
                </div>

            </div>

            <!-- Progress Section -->
            <div class="bg-slate-900 rounded-xl p-6 mb-8">

                <h2 class="text-xl font-bold mb-4">
                    Continue Learning
                </h2>

                <div class="space-y-6">

                    <div>
                        <div class="flex justify-between">
                            <span>Web Development Fundamentals</span>
                            <span>65%</span>
                        </div>

                        <div class="w-full bg-slate-700 rounded-full h-3 mt-2">
                            <div class="bg-blue-500 h-3 rounded-full w-2/3"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between">
                            <span>Database Management</span>
                            <span>42%</span>
                        </div>

                        <div class="w-full bg-slate-700 rounded-full h-3 mt-2">
                            <div class="bg-green-500 h-3 rounded-full w-1/2"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between">
                            <span>Networking Basics</span>
                            <span>89%</span>
                        </div>

                        <div class="w-full bg-slate-700 rounded-full h-3 mt-2">
                            <div class="bg-yellow-500 h-3 rounded-full w-5/6"></div>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Bottom Grid -->
            <div class="grid md:grid-cols-2 gap-6">

                <!-- Recent Quiz Results -->
                <div class="bg-slate-900 rounded-xl p-6">

                    <h2 class="text-xl font-bold mb-4">
                        Recent Quiz Results
                    </h2>

                    <table class="w-full">

                        <tr class="text-slate-400 border-b border-slate-700">
                            <th class="text-left py-2">Quiz</th>
                            <th class="text-left py-2">Score</th>
                        </tr>

                        <tr>
                            <td class="py-3">Laravel Basics</td>
                            <td class="text-green-400">95%</td>
                        </tr>

                        <tr>
                            <td class="py-3">Database Design</td>
                            <td class="text-green-400">88%</td>
                        </tr>

                        <tr>
                            <td class="py-3">Networking</td>
                            <td class="text-green-400">91%</td>
                        </tr>

                    </table>

                </div>

                <!-- Achievements -->
                <div class="bg-slate-900 rounded-xl p-6">

                    <h2 class="text-xl font-bold mb-4">
                        Achievements
                    </h2>

                    <div class="grid grid-cols-2 gap-4">

                        <div class="bg-slate-800 rounded-lg p-4 text-center">
                            🏅 Quiz Master
                        </div>

                        <div class="bg-slate-800 rounded-lg p-4 text-center">
                            🏅 Fast Learner
                        </div>

                        <div class="bg-slate-800 rounded-lg p-4 text-center">
                            🏅 Flashcard Creator
                        </div>

                        <div class="bg-slate-800 rounded-lg p-4 text-center">
                            🏅 Study Streak
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>

</div>

</body>
</html>