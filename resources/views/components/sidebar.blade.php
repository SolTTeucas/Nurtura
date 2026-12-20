
<aside class="sidebar">

    <div class="sidebar-brand">
        <h4>Nurtura</h4>
    </div>

    <p class="sidebar-label">Operational & Financial</p>

    <nav class="sidebar-navigation">

        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
           title="Dashboard">
            <span class="sidebar-icon">⌂</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('farms.index') }}"
           class="sidebar-link {{ request()->routeIs('farms.*') ? 'active' : '' }}"
           title="Farms and Planting Cycles">
            <span class="sidebar-icon">▦</span>
            <span>Farms and Planting Cycles</span>
        </a>

        <a href="{{ route('expenses.index') }}"
           class="sidebar-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}"
           title="Expenses">
            <span class="sidebar-icon">↘</span>
            <span>Expenses</span>
        </a>

        <a href="{{ route('harvests.index') }}"
           class="sidebar-link {{ request()->routeIs('harvests.*') ? 'active' : '' }}"
           title="Harvests and Sales">
            <span class="sidebar-icon">♧</span>
            <span>Harvests and Sales</span>
        </a>

    </nav>

    <div class="sidebar-footer">
        <span> Nurtura · Farm Management</span>
    </div>

</aside>
