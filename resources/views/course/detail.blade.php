<x-layouts.app title="Course Details">

    <div class="w-full max-w-3xl mx-auto">

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">

            {{-- Page heading --}}
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Course Details
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    View information about this course.
                </p>
            </div>

            {{-- Course information --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">ID</p>
                    <p class="text-base font-semibold text-gray-900">
                        {{ $course->id }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Name</p>
                    <p class="text-base font-semibold text-gray-900">
                        {{ $course->name }}
                    </p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-sm font-medium text-gray-500 mb-1">Description</p>
                    <p class="text-base text-gray-900">
                        {{ $course->description }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Duration</p>
                    <p class="text-base font-semibold text-gray-900">
                        {{ $course->duration }} weeks
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Fee</p>
                    <p class="text-base font-semibold text-gray-900">
                        {{ $course->fee }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Difficulty</p>
                    <p class="text-base font-semibold text-gray-900">
                        {{ $course->difficulty }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Is Active</p>

                    @if($course->is_active)
                        <span class="inline-block px-3 py-1 text-sm font-medium bg-green-100 text-green-700 rounded-full">
                            Active
                        </span>
                    @else
                        <span class="inline-block px-3 py-1 text-sm font-medium bg-red-100 text-red-700 rounded-full">
                            Inactive
                        </span>
                    @endif
                </div>

            </div>

            {{-- Actions --}}
            <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-gray-200">

                <a href="{{ route('courses.edit', $course) }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-center transition">
                    Edit Course
                </a>

                <a href="{{ route('courses.index') }}"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-center transition">
                    Back to Courses
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
