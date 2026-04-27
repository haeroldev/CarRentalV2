<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <i class="bi bi-car-front"></i>
            <span>CarRental</span>
        </div>
    </div>
    <ul class="sidebar-menu">
        <li><a href="{{ route('Dashboard') }}" class="@if(request()->routeIs('Dashboard')) active @endif"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
        <li><a href="{{ route('vehicles') }}" class="@if(request()->routeIs('vehicles')) active @endif"><i class="bi bi-car-front"></i> Vehicles</a></li>
        <li><a href="{{ route('bookings') }}" class="@if(request()->routeIs('bookings')) active @endif"><i class="bi bi-calendar-event"></i> Bookings</a></li>
        <li><a href="{{ route('customers') }}" class="@if(request()->routeIs('customers')) active @endif"><i class="bi bi-person-lines-fill"></i> Customers</a></li>
        <li><a href="{{ route('payments') }}" class="@if(request()->routeIs('payments')) active @endif"><i class="bi bi-receipt"></i> Payments</a></li>
        <li><a href="{{ route('reports') }}" class="@if(request()->routeIs('reports')) active @endif"><i class="bi bi-bar-chart"></i> Reports</a></li>
        <li><a href="#"><i class="bi bi-gear"></i> Settings</a></li>
        <li><a href="{{ route('logout') }}"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
    </ul>
</aside>
