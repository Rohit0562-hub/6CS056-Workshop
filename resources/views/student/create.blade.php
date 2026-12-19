
<x-layouts.app title="Create Student">
    <div class="w-full max-w-2xl mx-auto">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">

            <h1 class="text-2xl font-bold text-gray-800 mb-6">
                Create Student
            </h1>

            <form action="{{ route('students.store') }}" method="POST">
                @csrf

                <x-students.form :student="new \App\Models\Student()" />

                <div class="flex flex-col sm:flex-row gap-3 mt-6">
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer transition">
                        Create Student
                    </button>

                    <a href="{{ route('students.index') }}"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-center transition">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-layouts.app>
