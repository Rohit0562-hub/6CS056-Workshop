<x-layouts.app title="Student Details">

    <div class="w-full max-w-3xl mx-auto">

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">

            {{-- Page heading --}}
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Student Details
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    View information about this student.
                </p>
            </div>

            {{-- Student information --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">ID</p>
                    <p class="text-base font-semibold text-gray-900">
                        {{ $student->id }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Name</p>
                    <p class="text-base font-semibold text-gray-900">
                        {{ $student->name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Email</p>
                    <p class="text-base font-semibold text-gray-900 break-all">
                        {{ $student->email }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Phone</p>
                    <p class="text-base font-semibold text-gray-900">
                        {{ $student->phone }}
                    </p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-sm font-medium text-gray-500 mb-1">Address</p>
                    <p class="text-base text-gray-900">
                        {{ $student->address }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Date of Birth</p>
                    <p class="text-base font-semibold text-gray-900">
                        {{ $student->date_of_birth?->format('d M Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Age</p>
                    <p class="text-base font-semibold text-gray-900">
                        {{ $student->age ?? 'Not Available' }}
                    </p>
                </div>

            </div>

            {{-- Actions --}}
            <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-gray-200">

                <a href="{{ route('students.edit', $student) }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-center transition">
                    Edit Student
                </a>

                <a href="{{ route('students.index') }}"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-center transition">
                    Back to Students
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>