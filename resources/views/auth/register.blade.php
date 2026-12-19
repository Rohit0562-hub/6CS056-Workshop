
<x-layouts.app title="User Registration">

    <div class="w-full max-w-md mx-auto">

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">

            {{-- Heading --}}
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    User Registration
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Create an account to get started.
                </p>
            </div>

            <form action="{{ route('users.register') }}" method="POST" novalidate class="space-y-4">
                @csrf

                {{-- Name --}}
                <div>
                    <label for="name" class="block mb-2 text-sm font-medium text-gray-700">
                        Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                    >

                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block mb-2 text-sm font-medium text-gray-700">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                    >

                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block mb-2 text-sm font-medium text-gray-700">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                    >

                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password Confirmation --}}
                <div>
                    <label for="password_confirmation" class="block mb-2 text-sm font-medium text-gray-700">
                        Password Confirmation
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                    >

                    @error('password_confirmation')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit button --}}
                <button type="submit"
                    class="w-full px-4 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 cursor-pointer transition">
                    Register
                </button>

                {{-- Login link --}}
                <p class="text-sm text-center text-gray-600 pt-2">
                    Already have an account?
                    <a href="{{ route('login') }}"
                        class="font-medium text-blue-600 hover:text-blue-800 hover:underline">
                        Login
                    </a>
                </p>

            </form>

        </div>

    </div>

</x-layouts.app>
