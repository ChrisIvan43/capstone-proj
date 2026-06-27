<x-app-layout>

<div class="p-6">

    <h1 class="text-3xl font-bold mb-6">
        My Courses
    </h1>

    <div class="grid grid-cols-3 gap-6">

        @forelse($courses as $course)

            <div class="bg-white rounded-lg shadow p-5">

                <h2 class="font-bold text-xl">
                    {{ $course->title }}
                </h2>

                <p class="text-gray-500 mt-2">
                    {{ $course->description }}
                </p>

                <div class="mt-4">
                    Progress:
                    {{ $course->pivot->progress }}%
                </div>

            </div>

        @empty

            <div>
                No courses enrolled.
            </div>

        @endforelse

    </div>

</div>

</x-app-layout>