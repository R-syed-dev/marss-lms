<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a>
            </li>
            <li class="nav-item d-none d-md-block"><a href="{{ route('volunteer.dashboard') }}" class="nav-link">Dashboard</a></li>
        </ul>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    @php $u = auth()->user(); $avatar = $u->volunteerProfile?->avatar; @endphp
                    @if($avatar)
                        <img src="{{ asset('storage/' . $avatar) }}" class="user-image rounded-circle shadow" alt="User" style="object-fit: cover;">
                    @else
                        <img src="{{ asset('vendor/adminlte/assets/img/user2-160x160.jpg') }}" class="user-image rounded-circle shadow" alt="User">
                    @endif
                    <span class="d-none d-md-inline">{{ $u->name ?? 'Volunteer' }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <li class="user-header text-bg-primary">
                        @if($avatar)
                            <img src="{{ asset('storage/' . $avatar) }}" class="rounded-circle shadow" alt="User" style="object-fit: cover;">
                        @else
                            <img src="{{ asset('vendor/adminlte/assets/img/user2-160x160.jpg') }}" class="rounded-circle shadow" alt="User">
                        @endif
                        <p>{{ $u->name }}<small>{{ $u->email }}</small></p>
                    </li>
                    <li class="user-footer">
                        <a href="{{ route('volunteer.profile') }}" class="btn btn-default btn-flat">My Profile</a>
                        <a href="{{ route('volunteer.profile.edit') }}" class="btn btn-default btn-flat">Update Profile</a>
                        <a href="{{ route('volunteer.password.change') }}" class="btn btn-default btn-flat">Change Password</a>
                        <a href="{{ url('/') }}" class="btn btn-default btn-flat">Public Site</a>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-default btn-flat float-end">Sign out</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
