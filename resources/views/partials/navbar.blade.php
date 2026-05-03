<header class="sticky-top z-50 border-bottom bg-white shadow-sm">
    <nav class="navbar navbar-expand-md navbar-light bg-white">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none text-dark" href="{{ url('/') }}">
                @include('partials.marss-logo', ['maxHeight' => 44])
                {{-- <span class="fw-semibold fs-5">Marss Volunteer and Training</span> --}}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav align-items-center gap-2 gap-md-4 me-auto mb-2 mb-md-0">
                    @auth
                    <li class="nav-item">
                        <a class="nav-link text-secondary {{ request()->is('dashboard') ? 'text-volunteer-primary fw-medium' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary {{ request()->is('volunteer/profile*') || request()->is('admin/profile*') ? 'text-volunteer-primary fw-medium' : '' }}" href="{{ route(Auth::user()->hasRole('Admin') ? 'admin.profile' : 'volunteer.profile') }}">Profile</a>
                    </li>
                    @endauth
                </ul>
                <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-2">
                    @auth
                    @if(Auth::user()->hasRole('Admin'))
                    <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.dashboard') }}">Admin Panel</a>
                    @endif
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2" type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                            @php $u = Auth::user(); $avatar = $u->volunteerProfile?->avatar; $profilePrefix = $u->hasRole('Admin') ? 'admin' : 'volunteer'; @endphp
                            @if($avatar)
                                <img src="{{ asset('storage/' . $avatar) }}" alt="Profile" class="rounded-circle" width="32" height="32" style="object-fit: cover;">
                            @else
                                <span class="rounded-circle bg-volunteer-primary text-white d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.9rem;">{{ strtoupper(substr($u->name, 0, 1)) }}</span>
                            @endif
                            <span class="d-none d-sm-inline">{{ $u->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userMenu">
                            <li><a class="dropdown-item" href="{{ route($profilePrefix . '.profile') }}">My Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route($profilePrefix . '.profile.edit') }}">Update Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route($profilePrefix . '.password.change') }}">Change Password</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="px-2">@csrf<button type="submit" class="dropdown-item text-danger">Logout</button></form>
                            </li>
                        </ul>
                    </div>
                    @else
                    <a class="btn btn-link text-secondary text-decoration-none" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-volunteer-primary" href="{{ route('register') }}">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>
