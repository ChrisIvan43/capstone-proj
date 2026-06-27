<aside class="w-64 bg-slate-900 text-white min-h-screen fixed">

    <div class="p-6 border-b border-slate-700">

        <h1 class="text-2xl font-bold text-blue-400">
            StudyCraft
        </h1>

        <p class="text-sm text-gray-400">
            Student Portal
        </p>

    </div>

    <nav class="mt-5">

        <a href="/student"
           class="block px-6 py-3 hover:bg-slate-800">
            🏠 Dashboard
        </a>

        <div class="px-6 mt-5 text-xs uppercase text-gray-500">
            Learning Materials
        </div>

        <a href="#"
           class="block px-6 py-3 hover:bg-slate-800">
            📂 Upload Files
        </a>

        <a href="#"
           class="block px-6 py-3 hover:bg-slate-800">
            📁 My Documents
        </a>

        <div class="px-6 mt-5 text-xs uppercase text-gray-500">
            AI Learning
        </div>

        <a href="#"
           class="block px-6 py-3 hover:bg-slate-800">
            🤖 AI Summary
        </a>

        <a href="#"
           class="block px-6 py-3 hover:bg-slate-800">
            📝 AI Quiz
        </a>

        <a href="#"
           class="block px-6 py-3 hover:bg-slate-800">
            🃏 Flashcards
        </a>

        <a href="#"
           class="block px-6 py-3 hover:bg-slate-800">
            📈 Progress
        </a>

        <a href="#"
           class="block px-6 py-3 hover:bg-slate-800">
            🏆 Achievements
        </a>

        <a href="{{ route('profile.edit') }}"
           class="block px-6 py-3 hover:bg-slate-800">
            👤 Profile
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button class="w-full text-left px-6 py-3 hover:bg-red-600">
                🚪 Logout
            </button>

        </form>

    </nav>

</aside>