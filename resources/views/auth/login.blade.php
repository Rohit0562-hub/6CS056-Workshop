
<x-layouts.app title="User Login">

    <div class="w-full max-w-md mx-auto">

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">

            {{-- Heading --}}
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    User Login
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Sign in to access your account.
                </p>
            </div>

            <form action="{{ route('users.login.submit') }}" method="POST" class="space-y-4">
                @csrf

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
                        minlength="8"
                        pattern=".*[^A-Za-z0-9\s].*"
                        required
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                    >

                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit button --}}
                <button type="submit"
                    class="w-full px-4 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 cursor-pointer transition">
                    Login
                </button>

                {{-- Registration link --}}
                <p class="text-sm text-center text-gray-600 pt-2">
                    Don't have an account?
                    <a href="{{ route('users.register') }}"
                        class="font-medium text-blue-600 hover:text-blue-800 hover:underline">
                        Register
                    </a>
                </p>

            </form>

        </div>

    </div>

</x-layouts.app>
