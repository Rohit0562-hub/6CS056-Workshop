<x-layouts.app title="User Registration">
    <h1>User Registration </h1>

    <form class="auth-form" action="{{ route('users.register') }}" method="POST" novalidate>

    @csrf

    <label>Name</label>
    <input type="text" name="name" value="{{ old('name') }}" required>
    @error('name')
        <p class="error">{{ $message }}</p>
    @enderror

    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}" required>
    @error('email')
        <p class="error">{{ $message }}</p>
    @enderror

    <label>Password</label>
    <input type="password" name="password" required>
    @error('password')
        <p class="error">{{ $message }}</p>
    @enderror

    <label>Password Confirmation</label>
    <input type="password" name="password_confirmation" required>
    @error('password_confirmation')
        <p class="error">{{ $message }}</p>
    @enderror


    <button type="submit" class="btn">Register</button>
    <a href=" {{ route('login') }}">Already have an account? Login</a>

    </form>

</x-layouts.app>
