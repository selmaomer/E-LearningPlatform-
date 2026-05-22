<nav class="navbar navbar-light navbar-vertical navbar-expand-xl">
    {{-- Navbar style --}}
    <script>
        var navbarStyle = localStorage.getItem("navbarStyle");
        if (navbarStyle && navbarStyle !== 'transparent') {
            document.querySelector('.navbar-vertical')
                .classList.add(`navbar-${navbarStyle}`);
        }
    </script>

    {{-- Brand --}}
    <div class="d-flex align-items-center">
        <div class="toggle-icon-wrapper">
            <button class="btn navbar-toggler-humburger-icon navbar-vertical-toggle"
                    data-bs-toggle="tooltip"
                    data-bs-placement="left"
                    title="Toggle Navigation">
                <span class="navbar-toggle-icon">
                    <span class="toggle-line"></span>
                </span>
            </button>
        </div>

        <a class="navbar-brand" href="#">
            <div class="d-flex align-items-center py-3">
                <img class="me-2"
                     src="{{ asset('admin/assets/logos/online-education.png') }}"
                     alt=""
                     width="40">
                <span class="font-sans-serif small text-primary">E-learning</span>
            </div>
        </a>
    </div>

    {{-- Sidebar content --}}
    <div class="collapse navbar-collapse" id="navbarVerticalCollapse">
        <div class="navbar-vertical-content scrollbar">
            <ul class="navbar-nav flex-column mb-3">

                {{-- Guest Links --}}
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('auth.login') }}">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon"><span class="fas fa-sign-in-alt"></span></span>
                                <span class="nav-link-text ps-1">Login</span>
                            </div>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('auth.register') }}">
                            <div class="d-flex align-items-center">
                                <span class="nav-link-icon"><span class="fas fa-user-plus"></span></span>
                                <span class="nav-link-text ps-1">Register</span>
                            </div>
                        </a>
                    </li>
                @endguest

                {{-- Authenticated Links --}}
                @auth
                    @php $user = auth()->user(); @endphp

                    {{-- Admin Menu --}}
                    @if($user->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                               href="{{ route('admin.dashboard') }}">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-icon"><span class="fas fa-chart-pie"></span></span>
                                    <span class="nav-link-text ps-1">Dashboard</span>
                                </div>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                               href="{{ route('admin.users.index') }}">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-icon"><span class="fas fa-users"></span></span>
                                    <span class="nav-link-text ps-1">Users</span>
                                </div>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}"
                               href="{{ route('admin.courses.index') }}">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-icon"><span class="fas fa-book"></span></span>
                                    <span class="nav-link-text ps-1">Courses</span>
                                </div>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                               href="{{ route('admin.categories.index') }}">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-icon"><span class="fas fa-tags"></span></span>
                                    <span class="nav-link-text ps-1">Categories</span>
                                </div>
                            </a>
                        </li>
                    @endif

                    {{-- Instructor Menu --}}
                 
@if($user->isInstructor())
 <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('instructor.dashboard') ? 'active' : '' }}"
             href="{{ route('instructor.dashboard') }}">
                    <div class="d-flex align-items-center">
                       <span class="nav-link-icon"><span class="fas fa-chart-pie"></span></span>
                        <span class="nav-link-text ps-1">Dashboard</span>
                        </div>
                       </a>
                        </li>
<li class="nav-item">
    <a class="nav-link collapsed"
       href="#instructorCoursesMenu"
       data-bs-toggle="collapse"
       aria-expanded="{{ request()->routeIs('instructor.courses.*')
            || request()->routeIs('instructor.lessons.*')
            || request()->routeIs('instructor.quizzes.*')
            ? 'true' : 'false' }}">

        <div class="d-flex align-items-center">
            <span class="nav-link-icon">
                <span class="fas fa-book-open"></span>
            </span>
            <span class="nav-link-text ps-1">Courses</span>
        </div>
    </a>

    <div class="collapse {{ request()->routeIs('instructor.courses.*')
            || request()->routeIs('instructor.lessons.*')
            || request()->routeIs('instructor.quizzes.*')
            ? 'show' : '' }}"
         id="instructorCoursesMenu">

        <ul class="nav flex-column ms-3">

            {{-- All Courses --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('instructor.courses.index') ? 'active' : '' }}"
                   href="{{ route('instructor.courses.index') }}">
                    All Courses
                </a>
            </li>

            {{-- Lessons & Quizzes (only when a course is selected) --}}
            @if(isset($course))

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('instructor.lessons.*') ? 'active' : '' }}"
                       href="{{ route('instructor.lessons.index', $course) }}">
                        Lessons
                    </a>
                </li>

               <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('instructor.quizzes.*') ? 'active' : '' }}"
                       href="{{ route('instructor.courses.quizzes.index',$course) }}">
                        Quizzes
                    </a>
                </li>

            @endif

        </ul>
    </div>
</li>

@endif

          {{-- Student Courses Menu --}}
@auth
@if($user->isStudent())
 <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}"
                               href="{{ route('student.dashboard') }}">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-icon"><span class="fas fa-chart-pie"></span></span>
                                    <span class="nav-link-text ps-1">Dashboard</span>
                                </div>
                            </a>
                        </li>
<li class="nav-item">
    <a class="nav-link collapsed"
       href="#studentCoursesMenu"
       data-bs-toggle="collapse"
       aria-expanded="{{ request()->routeIs('courses.*') ? 'true' : 'false' }}">
        <div class="d-flex align-items-center">
            <span class="nav-link-icon">
                <span class="fas fa-book-open"></span>
            </span>
            <span class="nav-link-text ps-1">Courses</span>
        </div>
    </a>

    <div class="collapse {{ request()->routeIs('courses.*') ? 'show' : '' }}" id="studentCoursesMenu">
        <ul class="nav flex-column ms-3">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('courses.index') ? 'active' : '' }}"
                   href="{{ route('student.courses.index') }}">
                   Browse Courses
                </a>
            </li>
        </ul>
    </div>
</li>
<li class="nav-item">
    <a class="nav-link collapsed"
       href="#studentCoursesMenu"
       data-bs-toggle="collapse"
       aria-expanded="{{ request()->routeIs('quizzes.*') ? 'true' : 'false' }}">
        <div class="d-flex align-items-center">
            <span class="nav-link-icon">
                <span class="fas fa-book-open"></span>
            </span>
            <span class="nav-link-text ps-1">quizzes</span>
        </div>
    </a>

    <div class="collapse {{ request()->routeIs('quizzes.*') ? 'show' : '' }}" id="studentCoursesMenu">
        <ul class="nav flex-column ms-3">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('quizzes.index') ? 'active' : '' }}"
                   href="{{ route('student.quizzes.index') }}">
                   Browse quizzes
                </a>
            </li>
        </ul>
    </div>
</li>


@endif
@endauth



                    {{-- Profile Menu (Instructor & Student) --}}
@auth
@if($user->isInstructor() || $user->isStudent())

@php
    $profileRoutePattern = $user->isInstructor()
        ? 'instructor.profile.*'
        : 'student.profile.*';
@endphp

<li class="nav-item">
    <a class="nav-link collapsed"
       href="#profileMenu"
       data-bs-toggle="collapse"
       aria-expanded="{{ request()->routeIs($profileRoutePattern) ? 'true' : 'false' }}">
        <div class="d-flex align-items-center">
            <span class="nav-link-icon">
                <span class="fas fa-user"></span>
            </span>
            <span class="nav-link-text ps-1">Profile</span>
        </div>
    </a>

    <div class="collapse {{ request()->routeIs($profileRoutePattern) ? 'show' : '' }}"
         id="profileMenu">

        <ul class="nav flex-column">

            {{-- Instructor --}}
            @if($user->isInstructor())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('instructor.profile.show') ? 'active' : '' }}"
                       href="{{ route('instructor.profile.show') }}">
                        Show Profile
                    </a>
                </li>

            <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('instructor.profile.edit') ? 'active' : '' }}"
                       href="{{ route('instructor.profile.edit') }}">
                        Edit Profile
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('instructor.profile.password') ? 'active' : '' }}"
                       href="{{ route('instructor.profile.password') }}">
                        Change Password
                    </a>
                </li>

            {{-- Student --}}
            @elseif($user->isStudent())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.profile.show') ? 'active' : '' }}"
                       href="{{ route('student.profile.show') }}">
                        Show Profile
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.profile.edit') ? 'active' : '' }}"
                       href="{{ route('student.profile.edit') }}">
                        Edit Profile
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.profile.password') ? 'active' : '' }}"
                       href="{{ route('student.profile.password') }}">
                        Change Password
                    </a>
                </li>
            @endif

        </ul>
    </div>
</li>

@endif
@endauth


                    {{-- Divider --}}
                    <li class="nav-item"><hr class="navbar-vertical-divider"></li>

                    {{-- Logout --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('auth.logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                           Logout
                        </a>

                        <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>
