
<x-layouts.app title="Students">

    <div class="w-full">

        {{-- Page heading --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Students
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    View and manage registered students.
                </p>
            </div>

            <a href="{{ route('students.create') }}"
                class="inline-block px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-center transition">
                Add Student
            </a>
        </div>

        {{-- Search section --}}
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4 sm:p-6 mb-6">

            <label for="student-search" class="block mb-2 text-sm font-medium text-gray-700">
                Search students
            </label>

            <div class="flex flex-col sm:flex-row gap-3">
                <input
                    class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                    type="search"
                    id="student-search"
                    name="search"
                    placeholder="Search students..."
                >

                <button type="button" id="search-button"
                    class="px-5 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer transition">
                    Search
                </button>
            </div>

        </div>

        {{-- Students table --}}
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">

            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-sm text-left text-gray-600">

                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Email</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Phone</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Date of Birth</th>
                            <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="student-table-body" class="divide-y divide-gray-200">
                    </tbody>

                </table>
            </div>

        </div>

        {{-- Pagination --}}
        <div id="student-pagination" class="mt-6 flex justify-center"></div>

    </div>

</x-layouts.app>
