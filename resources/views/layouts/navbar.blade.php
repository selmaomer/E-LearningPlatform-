<nav class="navbar navbar-standard navbar-expand-lg fixed-top navbar-dark bg-primary" data-navbar-darken-on-scroll="data-navbar-darken-on-scroll">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand" href="{{ route('home') }}">
            <span class="text-white dark__text-white">E-Learning Platform</span>
        </a>

        <!-- Toggler -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarStandard"
            aria-controls="navbarStandard" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar links -->
        <div class="collapse navbar-collapse" id="navbarStandard">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>

                @if(Route::has('courses'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('courses') }}">Courses</a>
                    </li>
                @endif

                <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
            </ul>

            <!-- Right side: Theme toggle + Auth -->
            <ul class="navbar-nav ms-auto align-items-center">

                <!-- Theme toggle -->
                <li class="nav-item d-flex align-items-center me-3">
                    <div class="nav-link theme-switch-toggle fa-icon-wait p-0">
                        <input class="form-check-input ms-0 theme-switch-toggle-input" id="themeControlToggle" type="checkbox" data-theme-control="theme" value="dark">
                        <label class="theme-switch-toggle-label theme-switch-toggle-light" for="themeControlToggle">
                            <span class="fas fa-sun"></span>
                        </label>
                        <label class="theme-switch-toggle-label theme-switch-toggle-dark" for="themeControlToggle">
                            <span class="fas fa-moon"></span>
                        </label>
                    </div>
                </li>

                <!-- Auth Links -->
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('auth.login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('auth.register') }}">Register</a></li>
                @else

                    <!-- Role-based Dashboard -->
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                    @elseif(auth()->user()->role === 'instructor')
                        <li class="nav-item"><a class="nav-link" href="{{ route('instructor.dashboard') }}">Instructor Dashboard</a></li>
                    @elseif(auth()->user()->role === 'student')
                        <li class="nav-item"><a class="nav-link" href="{{ route('student.dashboard') }}">My Courses</a></li>
                    @endif

                   
                    <!-- Logout -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('auth.logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                           Logout
                        </a>
                        <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>

                @endguest
            </ul>
        </div>
    </div>
</nav>
