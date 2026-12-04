<x-layouts.app title="User Registration">
    <h1>User Registration </h1>

    <form action=" {{ route('users.register') }}" method="POST">

    @csrf

    <label>Name</label>
    <input type="text" name="name" value="{{ old('name') }}"> 

    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}">

    <label>Password</label>
    <input type="password" name="password">

    <label>Password Confirmation</label>
    <input type="password" name="password_confirmation">


    <button type="submit" class="btn">Register</button>
    <a href=" {{ route('login') }}">Already have an account? Login</a>

    </form>

</x-layouts.app>
