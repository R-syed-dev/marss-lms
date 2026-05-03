<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            @include('partials.marss-logo', ['class' => 'brand-image shadow', 'maxHeight' => 33])
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-header">MANAGEMENT</li>
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-people-fill"></i>
                        <p>Users</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.volunteer-registrations.index') }}" class="nav-link {{ request()->routeIs('admin.volunteer-registrations.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-person-badge"></i>
                        <p>Volunteer registrations</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#menuRoles" aria-expanded="false">
                        <i class="nav-icon bi bi-shield-lock"></i>
                        <p>Roles & Permissions <i class="nav-arrow bi bi-chevron-right"></i></p>
                    </a>
                    <ul class="nav nav-treeview collapse {{ request()->routeIs('admin.roles.*') || request()->routeIs('admin.permissions.*') ? 'show' : '' }}" id="menuRoles">
                        <li class="nav-item">
                            <a href="{{ route('admin.roles.index') }}" class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Roles</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.permissions.index') }}" class="nav-link {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Permissions</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.trainings.index') }}" class="nav-link {{ request()->routeIs('admin.trainings.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-book-half"></i>
                        <p>Trainings</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->routeIs('admin.forms.*') || request()->routeIs('admin.form-submissions.*') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#menuForms" aria-expanded="{{ request()->routeIs('admin.forms.*') || request()->routeIs('admin.form-submissions.*') ? 'true' : 'false' }}">
                        <i class="nav-icon bi bi-file-earmark-text"></i>
                        <p>Forms <i class="nav-arrow bi bi-chevron-right"></i></p>
                    </a>
                    <ul class="nav nav-treeview collapse {{ request()->routeIs('admin.forms.*') || request()->routeIs('admin.form-submissions.*') ? 'show' : '' }}" id="menuForms">
                        <li class="nav-item">
                            <a href="{{ route('admin.form-submissions.index') }}" class="nav-link {{ request()->routeIs('admin.form-submissions.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Listing</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.attendance.index') }}" class="nav-link {{ request()->routeIs('admin.attendance.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-clipboard-check"></i>
                        <p>Attendance</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.training-completed.index') }}" class="nav-link {{ request()->routeIs('admin.training-completed.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-check2-circle"></i>
                        <p>Training completed</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
