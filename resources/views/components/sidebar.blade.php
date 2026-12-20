<aside class="sidebar" id="appSidebar">
    {{-- Brand and collapse control --}}
    <div class="sidebar-header">
        <a href="{{ route('dashboard') }}" class="sidebar-brand" aria-label="Nurtura Dashboard">
            <span class="sidebar-brand-mark">N</span>
            <span class="sidebar-brand-name">Nurtura</span>
        </a>

        <button type="button"
                class="sidebar-collapse-btn"
                id="sidebarToggle"
                aria-label="Collapse sidebar"
                title="Collapse sidebar">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="m15 18-6-6 6-6"/>
            </svg>
        </button>
    </div>

    {{-- Search --}}
    <div class="sidebar-search">
        <button type="button"
                class="sidebar-search-icon"
                id="sidebarSearchToggle"
                aria-label="Search navigation"
                title="Search">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="m16 16 4 4"/>
            </svg>
        </button>

        <input type="search"
               id="sidebarSearch"
               placeholder="Search..."
               autocomplete="off"
               aria-label="Search navigation">

        <span class="sidebar-search-shortcut">⌘ K</span>
    </div>

    <div class="sidebar-divider"></div>

    {{-- Navigation --}}
    <div class="sidebar-nav-section">
        <p class="sidebar-label">Operational &amp; Financial</p>

        <nav class="sidebar-navigation" id="sidebarNavigation">

            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
               title="Dashboard"
               data-label="Dashboard">
                <span class="sidebar-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="3" width="8" height="8" rx="2"/>
                        <rect x="13" y="3" width="8" height="5" rx="2"/>
                        <rect x="13" y="10" width="8" height="11" rx="2"/>
                        <rect x="3" y="13" width="8" height="8" rx="2"/>
                    </svg>
                </span>
                <span class="sidebar-link-text">Dashboard</span>
            </a>

            <a href="{{ route('farms.index') }}"
               class="sidebar-link {{ request()->routeIs('farms.*') ? 'active' : '' }}"
               title="Farms and Planting Cycles"
               data-label="Farms and Planting Cycles">
                <span class="sidebar-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 21V9l9-6 9 6v12"/>
                        <path d="M9 21v-8h6v8"/>
                        <path d="M3 10h18"/>
                    </svg>
                </span>
                <span class="sidebar-link-text">Farms and Planting Cycles</span>
            </a>

            <a href="{{ route('expenses.index') }}"
               class="sidebar-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}"
               title="Expenses"
               data-label="Expenses">
                <span class="sidebar-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 3v18"/>
                        <path d="M17 7H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H7"/>
                    </svg>
                </span>
                <span class="sidebar-link-text">Expenses</span>
            </a>

            <a href="{{ route('harvests.index') }}"
               class="sidebar-link {{ request()->routeIs('harvests.*') ? 'active' : '' }}"
               title="Harvests and Sales"
               data-label="Harvests and Sales">
                <span class="sidebar-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 21V11"/>
                        <path d="M12 13C6 13 4 9 4 5c5 0 8 2 8 8Z"/>
                        <path d="M12 17c0-5 3-8 8-8 0 5-3 8-8 8Z"/>
                    </svg>
                </span>
                <span class="sidebar-link-text">Harvests and Sales</span>
            </a>

            <p class="sidebar-search-empty" id="sidebarSearchEmpty">
                No matching pages found.
            </p>
        </nav>
    </div>

    {{-- Bottom utilities --}}
    <div class="sidebar-bottom">

        <div class="sidebar-utility-list">

            {{-- Help --}}
            <div class="sidebar-utility-wrapper">
                <button type="button"
                        class="sidebar-utility-btn"
                        data-sidebar-panel="help"
                        title="Help"
                        aria-label="Help">
                    <span class="sidebar-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M9.6 9a2.5 2.5 0 1 1 4.4 1.6c-1.2 1.1-2 1.5-2 3"/>
                            <path d="M12 17.5h.01"/>
                        </svg>
                    </span>
                    <span class="sidebar-utility-text">Help</span>
                </button>
            </div>

            {{-- Notifications --}}
            <div class="sidebar-utility-wrapper">
                <button type="button"
                        class="sidebar-utility-btn"
                        data-sidebar-panel="notifications"
                        title="Notifications"
                        aria-label="Notifications">
                    <span class="sidebar-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                            <path d="M10 21h4"/>
                        </svg>
                    </span>
                    <span class="sidebar-utility-text">Notifications</span>
                    <span class="sidebar-notification-dot"></span>
                </button>
            </div>

            {{-- Settings --}}
            <div class="sidebar-utility-wrapper">
                <button type="button"
                        class="sidebar-utility-btn"
                        data-sidebar-panel="settings"
                        title="Settings"
                        aria-label="Settings">
                    <span class="sidebar-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="3"/>
                            <path d="m19.4 15 .1.1a1.7 1.7 0 0 1-2.4 2.4l-.1-.1a1.7 1.7 0 0 0-2.9 1.2v.2a1.7 1.7 0 0 1-3.4 0v-.2a1.7 1.7 0 0 0-2.9-1.2l-.1.1a1.7 1.7 0 0 1-2.4-2.4l.1-.1a1.7 1.7 0 0 0-1.2-2.9H4a1.7 1.7 0 0 1 0-3.4h.2a1.7 1.7 0 0 0 1.2-2.9l-.1-.1a1.7 1.7 0 0 1 2.4-2.4l.1.1a1.7 1.7 0 0 0 2.9-1.2V4a1.7 1.7 0 0 1 3.4 0v.2a1.7 1.7 0 0 0 2.9 1.2l.1-.1a1.7 1.7 0 0 1 2.4 2.4l-.1.1a1.7 1.7 0 0 0 1.2 2.9h.2a1.7 1.7 0 0 1 0 3.4h-.2a1.7 1.7 0 0 0-1.2.9Z"/>
                        </svg>
                    </span>
                    <span class="sidebar-utility-text">Settings</span>
                </button>
            </div>
        </div>

        <div class="sidebar-divider sidebar-bottom-divider"></div>

        {{-- Profile --}}
        <div class="sidebar-profile-wrapper">
            <button type="button"
                    class="sidebar-profile"
                    data-sidebar-panel="account"
                    title="Account"
                    aria-label="Account settings">
                <span class="sidebar-avatar">U</span>

                <span class="sidebar-profile-info">
                    <span class="sidebar-profile-name">User Account</span>
                    <span class="sidebar-profile-role">Farm Manager</span>
                </span>

                <span class="sidebar-profile-menu">⋯</span>
            </button>
        </div>
    </div>

    {{-- Utility popover --}}
    <div class="sidebar-popover" id="sidebarPopover" hidden>
        <div class="sidebar-popover-header">
            <strong id="sidebarPopoverTitle">Menu</strong>
            <button type="button" id="sidebarPopoverClose" aria-label="Close">×</button>
        </div>
        <div class="sidebar-popover-content" id="sidebarPopoverContent"></div>
    </div>
</aside>
