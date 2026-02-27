@if (Auth::user()->role === 'merchant')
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
        <div class="nav-item {{ request()->is('merchant/orders') ? 'active' : '' }}"
            onclick="location.href='/merchant/orders'">
            <i class="ri-calendar-todo-line"></i> <span>Orders</span>
        </div>
    </div>
    <div class="sidebar-bottom">
        <div class="nav-item {{ request()->is('merchant/profile') ? 'active' : '' }}"
            onclick="location.href='/merchant/profile'">
            <i class="ri-user-3-fill"></i> <span>Profile</span>
        </div>
        <div class="nav-item logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="background: none; border: none; color: white; cursor: pointer;">
                    <i class="ri-logout-box-r-line" style="padding-right: 12px"></i> <span>Log Out</span>
                </button>
            </form>
            
        </div>
    </div>
</nav>
    
@else
    <nav class="sidebar">
    <div class="sidebar-top">
        <div class="nav-item {{ request()->is('customer/dashboard') ? 'active' : '' }}"
            onclick="location.href='/customer/dashboard'">
            <i class="ri-home-4-line"></i> <span>Home</span>
        </div>
        <div class="nav-item {{ request()->is('customer/menu') ? 'active' : '' }}"
            onclick="location.href='/customer/menu'">
            <i class="ri-briefcase-line"></i> <span>Menu</span>
        </div>
        <div class="nav-item {{ request()->is('customer/orders') ? 'active' : '' }}"
            onclick="location.href='/customer/orders'">
            <i class="ri-calendar-todo-line"></i> <span>Orders</span>
        </div>
    </div>
    <div class="sidebar-bottom">
        {{-- <div class="nav-item {{ request()->is('merchant/profile') ? 'active' : '' }}"
            onclick="location.href='/merchant/profile'">
            <i class="ri-user-3-fill"></i> <span>Profile</span>
        </div> --}}
        <div class="nav-item logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="background: none; border: none; color: white; cursor: pointer;">
                    <i class="ri-logout-box-r-line" style="padding-right: 12px"></i> <span>Log Out</span>
                </button>
            </form>
            
        </div>
    </div>
</nav>
@endif
