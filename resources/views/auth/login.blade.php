<x-layouts.app title="User Login">
    <h1>User Login</h1>

    <form action="{{ route('users.login.submit') }}" method="POST">
        @csrf

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">

        <label>Password</label>
        <input type="password" name="password">

        <button type="submit" class="btn">Login</button>
        <a href="{{ route('students.index') }}">Cancel</a>
    </form>

</x-layouts.app>
        
