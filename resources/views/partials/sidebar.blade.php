<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">
        <div class="brand-icon">T</div>
        <span>TaskManager</span>
    </div>

    <div class="sidebar-menu">

        <p class="menu-label">MENU</p>

        <a href="{{ route('dashboard') }}"
           class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">

            <span class="menu-icon">▦</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ Route::has('projects.index') ? route('projects.index') : '#' }}"
           class="menu-item {{ request()->routeIs('projects.*') ? 'active' : '' }}">

            <span class="menu-icon">▣</span>
            <span>Projects</span>
        </a>

        <a href="{{ Route::has('tasks.index') ? route('tasks.index') : '#' }}"
           class="menu-item {{ request()->routeIs('tasks.*') ? 'active' : '' }}">

            <span class="menu-icon">☑</span>
            <span>My Tasks</span>
        </a>

        {{-- @can('view users')
        <p class="menu-label">MANAGEMENT</p>

            <a href="{{ route('team-members.index') }}" class="menu-item"
               class="menu-item {{ request()->routeIs('team-members.*') ? 'active' : '' }}">
                <span class="menu-icon">♙</span>
                <span>Team Members</span>
            </a>
        @endcan

        @can('view reports')
            <a href="{{ route('reports.index') }}" class="menu-item"
               class="menu-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <span class="menu-icon">▤</span>
                <span>Reports</span>
            </a>
        @endcan --}}

        @if(auth()->user()->can('view users'))
            <a href="{{ route('team-members.index') }}"
            class="menu-item {{ request()->routeIs('team-members.*') ? 'active' : '' }}">
                <span class="menu-icon">♙</span>
                <span>Team Members</span>
            </a>
        @endif

        @if(auth()->user()->can('view reports'))
            <a href="{{ route('reports.index') }}"
            class="menu-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <span class="menu-icon">▤</span>
                <span>Reports</span>
            </a>
        @endif

        @if(auth()->user()->can('manage users'))
            <a href="{{ route('roles.index') }}"
            class="menu-item {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                <span class="menu-icon">♙</span>
                <span>Roles & Permissions</span>
            </a>
        @endif

        <p class="menu-label">PREFERENCES</p>

        <a href="{{ route('settings.index') }}"
        class="menu-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <span class="menu-icon">⚙</span>
            <span>Settings</span>
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="menu-item logout-menu-item">
                <span class="menu-icon">↪</span>
                <span>Logout</span>
            </button>
        </form>

    </div>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <small>Member</small>
            </div>
        </div>
    </div>

</aside>