<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">Training Institue</a>

    
    <div class="navbar-actions">
        
    @auth
        <a href="{{ route('students.index') }}"
            class="{{ request()->routeIs('students.*') ? 'active' : '' }}"> Students </a>

        <a href="{{ route('courses.index') }}"
            class="{{ request()->routeIs('courses.*') ? 'active' : '' }}"> Courses </a>

        <span class="navbar-welcome">Welcome {{ auth()->user()->name }}</span>

        <form class="logout-form" action="{{ route('users.logout') }}" method="POST">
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
