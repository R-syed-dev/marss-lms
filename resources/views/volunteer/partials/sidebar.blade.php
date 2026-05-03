<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('volunteer.dashboard') }}" class="brand-link">
            @include('partials.marss-logo', ['class' => 'brand-image shadow', 'maxHeight' => 33])
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('volunteer.dashboard') }}" class="nav-link {{ request()->routeIs('volunteer.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('volunteer.trainings.index') }}" class="nav-link {{ request()->routeIs('volunteer.trainings.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-book-half"></i>
                        <p>My Trainings</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link {{ request()->routeIs('volunteer.forms.*') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#menuVolunteerForms" aria-expanded="{{ request()->routeIs('volunteer.forms.*') ? 'true' : 'false' }}">
                        <i class="nav-icon bi bi-file-earmark-text"></i>
                        <p>Forms <i class="nav-arrow bi bi-chevron-right"></i></p>
                    </a>
                    <ul class="nav nav-treeview collapse {{ request()->routeIs('volunteer.forms.*') ? 'show' : '' }}" id="menuVolunteerForms">
                        <li class="nav-item">
                            <a href="{{ route('volunteer.forms.volunteer-registration') }}" class="nav-link {{ request()->routeIs('volunteer.forms.volunteer-registration') || request()->routeIs('volunteer.forms.volunteer-registration.submit') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Volunteer Registration</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('volunteer.forms.fill') }}" class="nav-link {{ request()->routeIs('volunteer.forms.fill') || request()->routeIs('volunteer.forms.fill.submit') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Form</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('volunteer.forms.submissions.index') }}" class="nav-link {{ request()->routeIs('volunteer.forms.submissions.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-circle"></i>
                                <p>Listing</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="{{ route('volunteer.training-completed.index') }}" class="nav-link {{ request()->routeIs('volunteer.training-completed.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-check2-circle"></i>
                        <p>Training completed</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
