<x-layouts.student>

<div class="space-y-8">

    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl p-8 text-white">

        <h1 class="text-4xl font-bold">

            Welcome back,

            {{ auth()->user()->name }}

        </h1>

        <p class="mt-3">

            Continue learning with AI-powered summaries,
            quizzes, and flashcards.

        </p>

    </div>

    <div class="grid grid-cols-4 gap-6">

        <div class="bg-white rounded-xl shadow p-6">

            <h3 class="text-gray-500">

                Documents

            </h3>

            <h2 class="text-4xl font-bold">

                0

            </h2>

        </div>

        <div class="bg-white rounded-xl shadow p-6">

            <h3 class="text-gray-500">

                Summaries

            </h3>

            <h2 class="text-4xl font-bold">

                0

            </h2>

        </div>

        <div class="bg-white rounded-xl shadow p-6">

            <h3 class="text-gray-500">

                Quizzes

            </h3>

            <h2 class="text-4xl font-bold">

                0

            </h2>

        </div>

        <div class="bg-white rounded-xl shadow p-6">

            <h3 class="text-gray-500">

                Flashcards

            </h3>

            <h2 class="text-4xl font-bold">

                0

            </h2>

        </div>

    </div>

    <div class="grid grid-cols-2 gap-6">

        <div class="bg-white rounded-xl shadow p-6">

            <h2 class="font-bold text-xl mb-4">

                🚀 Quick Actions

            </h2>

            <div class="space-y-3">

                <button class="bg-blue-600 text-white px-5 py-3 rounded-lg w-full">

                    Upload Learning Material

                </button>

                <button class="bg-green-600 text-white px-5 py-3 rounded-lg w-full">

                    Generate AI Summary

                </button>

                <button class="bg-purple-600 text-white px-5 py-3 rounded-lg w-full">

                    Create AI Quiz

                </button>

                <button class="bg-orange-500 text-white px-5 py-3 rounded-lg w-full">

                    Generate Flashcards

                </button>

            </div>

        </div>

        <div class="bg-white rounded-xl shadow p-6">

            <h2 class="font-bold text-xl mb-4">

                📚 Recent Learning

            </h2>

            <p class="text-gray-500">

                No learning materials uploaded yet.

            </p>

        </div>

    </div>

</div>

</x-layouts.student>