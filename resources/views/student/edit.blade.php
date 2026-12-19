
<x-layouts.app title="Edit Student">
    <div class="w-full max-w-2xl mx-auto">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">

            <h1 class="text-2xl font-bold text-gray-800 mb-6">
                Edit Student
            </h1>

            <form action="{{ route('students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')

                <x-students.form :student="$student" />

                <div class="flex flex-col sm:flex-row gap-3 mt-6">
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer transition">
                        Update Student
                    </button>

                    <a href="{{ route('students.show', $student) }}"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-center transition">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-layouts.app>
