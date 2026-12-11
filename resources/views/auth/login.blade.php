<x-layouts.app title="User Login">
    <h1>User Login</h1>

    <form class="auth-form" action="{{ route('users.login.submit') }}" method="POST">
        @csrf

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Password</label>
        <input type="password" name="password" minlength="8" pattern=".*[^A-Za-z0-9\s].*" required>
        @error('password')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit" class="btn">Login</button>
        <a href=" {{ route('users.register') }}">Don't have an account? Register</a>
    </form>

</x-layouts.app>
        
