<nav class="sidebar">
    <div class="sidebar-top">
        <div class="nav-item {{ request()->is('merchant/dashboard') ? 'active' : '' }}"
            onclick="location.href='/merchant/dashboard'">
            <i class="ri-home-4-line"></i> <span>Home</span>
        </div>
        <div class="nav-item {{ request()->is('merchant/menu') ? 'active' : '' }}"
            onclick="location.href='/merchant/menu'">
            <i class="ri-briefcase-line"></i> <span>Menu</span>
        </div>
        <div class="nav-item">
            <i class="ri-calendar-todo-line"></i> <span>Orders</span>
        </div>
    </div>
    <div class="sidebar-bottom">
        <div class="nav-item {{ request()->is('merchant/profile') ? 'active' : '' }}"
            onclick="location.href='/merchant/profile'">
            <i class="ri-user-3-fill"></i> <span>Profile</span>
        </div>
        <div class="nav-item logout"><i class="ri-logout-box-r-line"></i> <span>Log Out</span></div>
    </div>
</nav>
