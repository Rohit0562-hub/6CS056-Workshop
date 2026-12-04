<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">Training Institue</a>

    
    <div>
        
    @auth
        <a href="{{ route('students.index') }}"
            class="{{ request()->routeIs('students.*') ? 'active' : '' }}"> Students </a>

        <a href="{{ route('courses.index') }}"
            class="{{ request()->routeIs('courses.*') ? 'active' : '' }}"> Courses </a>

        <span>Welcome {{ auth()->user()->name }}</span>

        <form action="{{ route('users.logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn">Logout</button>
        </form>
    @endauth

    @guest
        <a href="{{ route('login') }}">Login</a>
        
        <a href="{{ route('users.register') }}">Register</a>
    @endguest
    
    </div>
</nav>