<!-- Top Navbar -->
<nav class="navbar-top">
    <div class="navbar-top-left">
        <button class="btn btn-link d-md-none" id="sidebarToggle">
            <i class="bi bi-list" style="font-size: 24px;"></i>
        </button>
        <h5>@yield('page-title', 'Dashboard')</h5>
    </div>
    <div class="navbar-top-right">
        <div class="notification" style="cursor: pointer; position: relative;">
            <i class="bi bi-bell" style="font-size: 20px; color: var(--secondary-color);"></i>
            <span style="position: absolute; top: -5px; right: -10px; background: var(--primary-color); color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold;">3</span>
        </div>
        <div class="user-profile">
            <img src="https://ui-avatars.com/api/?name=John+Doe&background=FF8C00&color=fff" alt="User">
            <div>
                <div class="name">{{ auth()->user()->firstname ?? 'User' }}</div>
            </div>
        </div>
    </div>
</nav>
