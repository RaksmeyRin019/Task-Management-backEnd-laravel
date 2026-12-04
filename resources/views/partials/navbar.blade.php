<header class="navbar">

    <div class="navbar-left">

        <button class="menu-toggle" id="menuToggle">
            ☰
        </button>

        <h3>@yield('page-title', 'Dashboard')</h3>

    </div>

    <div class="navbar-right">

        <div class="navbar-date">
            {{ now()->format('d M Y') }}
        </div>

        <div class="navbar-user">

            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <span>{{ auth()->user()->name }}</span>

        </div>

    </div>

</header>