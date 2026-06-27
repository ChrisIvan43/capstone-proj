<header class="bg-white shadow h-16 flex justify-between items-center px-8">

    <div>
        <h2 class="text-xl font-semibold">
            Student Dashboard
        </h2>
    </div>

    <div class="flex items-center gap-3">

        <div class="text-right">
            <p class="font-semibold">
                {{ auth()->user()->name }}
            </p>

            <small class="text-gray-500">
                Student
            </small>
        </div>

        <img
            src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}"
            class="rounded-full w-10 h-10">

    </div>

</header>