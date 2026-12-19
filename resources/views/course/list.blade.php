<x-layouts.app title="Courses">

    <div class="w-full">

        {{-- Page heading --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Courses
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Browse and manage all available courses.
                </p>
            </div>

            <a href="{{ route('courses.create') }}"
                class="inline-block px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-center transition">
                Add Course
            </a>
        </div>

        {{-- Search section --}}
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 sm:p-6 mb-6">

            <label for="course-search" class="block mb-2 text-sm font-medium text-gray-700">
                Search courses
            </label>

            <div class="flex flex-col sm:flex-row gap-3">
                <input
                    class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                    type="search"
                    id="course-search"
                    name="search"
                    placeholder="Search by course name"
                >

                <button type="button" id="search-button"
                    class="px-5 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer transition">
                    Search
                </button>
            </div>

        </div>

        {{-- Courses table --}}
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1000px] text-sm text-left text-gray-600">

                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                            <th class="px-4 py-3 font-semibold">Description</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Duration</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Fee</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Difficulty</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Active</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Action</th>
                        </tr>
                    </thead>

                    <tbody id="course-results" class="divide-y divide-gray-200">
                        @include('course.partials.results', ['courses' => $courses])
                    </tbody>

                </table>
            </div>

        </div>

    </div>

</x-layouts.app>
