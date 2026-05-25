<nav id="sidebar" class="d-flex flex-column flex-shrink-0">
    <div class="p-3 fs-4 fw-bold border-bottom border-secondary text-center d-flex justify-content-center align-items-center"
        style="height: 73px;">
        <span class="sidebar-text">Worship-Cloud</span>
        <i class="fa-solid fa-water d-none collapsed-show text-info"></i>
    </div>

    <ul class="nav flex-column mt-2 pb-4">
        <li class="nav-section-title">Overview</li>
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-house fa-fw"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-divider"></li>
        <li class="nav-section-title">Network Audit</li>

        <li class="nav-item has-dropdown {{ request()->routeIs('admin.prayer.request*') ? 'open' : '' }}">
            <a href="#" class="nav-link {{ request()->routeIs('admin.prayer.request*') ? 'active' : '' }}">
                <i class="fa-solid fa-hands-praying fa-fw"></i>
                <span>Prayer Request</span>
                <i class="fa-solid fa-chevron-down dropdown-toggle-icon"></i>
            </a>
            <ul class="sidebar-dropdown-menu">
                <li><a href="{{ route('admin.prayer.request') }}">View Request</a></li>
                <li><a href="{{ route('admin.prayer.request.create') }}">Add Request</a></li>
            </ul>
        </li>
    </ul>
</nav>
