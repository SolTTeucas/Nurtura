// import 'bootstrap/dist/js/bootstrap.bundle.min.js';

import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    const appContainer = document.querySelector('.app-container');
    const sidebar = document.getElementById('appSidebar');

    if (!appContainer || !sidebar) return;

    const toggleButton = document.getElementById('sidebarToggle');
    const searchToggle = document.getElementById('sidebarSearchToggle');
    const searchInput = document.getElementById('sidebarSearch');
    const navigation = document.getElementById('sidebarNavigation');
    const searchEmpty = document.getElementById('sidebarSearchEmpty');

    const popover = document.getElementById('sidebarPopover');
    const popoverTitle = document.getElementById('sidebarPopoverTitle');
    const popoverContent = document.getElementById('sidebarPopoverContent');
    const popoverClose = document.getElementById('sidebarPopoverClose');

    const isMobile = () => window.matchMedia('(max-width: 768px)').matches;

    // Restore the user's preferred sidebar state.
    const savedState = localStorage.getItem('nurtura-sidebar-collapsed');

    if (savedState === 'true' || (savedState === null && isMobile())) {
        appContainer.classList.add('sidebar-collapsed');
    }

    function setSidebarState(collapsed) {
        appContainer.classList.toggle('sidebar-collapsed', collapsed);

        if (toggleButton) {
            toggleButton.setAttribute(
                'aria-label',
                collapsed ? 'Expand sidebar' : 'Collapse sidebar'
            );

            toggleButton.setAttribute(
                'title',
                collapsed ? 'Expand sidebar' : 'Collapse sidebar'
            );
        }

        localStorage.setItem('nurtura-sidebar-collapsed', collapsed);

        if (collapsed && searchInput) {
            searchInput.value = '';
            filterNavigation('');
        }
    }

    // Expand and collapse.
    toggleButton?.addEventListener('click', () => {
        const collapsed = appContainer.classList.contains('sidebar-collapsed');
        setSidebarState(!collapsed);
    });

    // Open search from the collapsed sidebar.
    searchToggle?.addEventListener('click', () => {
        if (appContainer.classList.contains('sidebar-collapsed')) {
            setSidebarState(false);
        }

        searchInput?.focus();
    });

    // Navigation search.
    function filterNavigation(query) {
        if (!navigation) return;

        const links = navigation.querySelectorAll('.sidebar-link');
        const normalizedQuery = query.trim().toLowerCase();
        let visibleCount = 0;

        links.forEach(link => {
            const label = (link.dataset.label || link.textContent).toLowerCase();
            const matches = label.includes(normalizedQuery);

            link.hidden = !matches;

            if (matches) visibleCount++;
        });

        if (searchEmpty) {
            searchEmpty.hidden = visibleCount !== 0 || normalizedQuery === '';
        }
    }

    searchInput?.addEventListener('input', event => {
        filterNavigation(event.target.value);
    });

    // Ctrl/Cmd + K focuses the sidebar search.
    document.addEventListener('keydown', event => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();

            if (appContainer.classList.contains('sidebar-collapsed')) {
                setSidebarState(false);
            }

            searchInput?.focus();
        }

        if (event.key === 'Escape') {
            closePopover();
            searchInput?.blur();
        }
    });

    // Popover content.
    const panelContent = {
        help: {
            title: 'Help & Support',
            content: `
                <p>Need a hand with Nurtura?</p>
                <p class="sidebar-popover-muted">
                    Help and support resources will be available here.
                </p>
            `
        },
        notifications: {
            title: 'Notifications',
            content: `
                <p>You are all caught up.</p>
                <p class="sidebar-popover-muted">
                    New farm activity and important updates will appear here.
                </p>
            `
        },
        settings: {
            title: 'Settings',
            content: `
                <p>Application settings</p>
                <p class="sidebar-popover-muted">
                    Account preferences and application settings will be available here.
                </p>
            `
        },
        account: {
            title: 'Your Account',
            content: `
                <p><strong>User Account</strong></p>
                <p class="sidebar-popover-muted">Farm Manager</p>
                <div class="sidebar-popover-divider"></div>
                <p class="sidebar-popover-muted">
                    Profile and account preferences will be available here.
                </p>
            `
        }
    };

    function openPopover(panelName, trigger) {
        const panel = panelContent[panelName];

        if (!panel || !popover) return;

        const wasOpen = !popover.hidden &&
            popover.dataset.activePanel === panelName;

        closePopover();

        if (wasOpen) return;

        popoverTitle.textContent = panel.title;
        popoverContent.innerHTML = panel.content;

        popover.dataset.activePanel = panelName;
        popover.dataset.trigger = trigger?.dataset.sidebarPanel || '';
        popover.hidden = false;
    }

    function closePopover() {
        if (!popover) return;

        popover.hidden = true;
        popover.dataset.activePanel = '';
    }

    sidebar.querySelectorAll('[data-sidebar-panel]').forEach(button => {
        button.addEventListener('click', () => {
            openPopover(button.dataset.sidebarPanel, button);
        });
    });

    popoverClose?.addEventListener('click', closePopover);

    document.addEventListener('click', event => {
        if (
            popover &&
            !popover.hidden &&
            !popover.contains(event.target) &&
            !event.target.closest('[data-sidebar-panel]')
        ) {
            closePopover();
        }
    });

    // Keep the sidebar compact on small screens.
    window.addEventListener('resize', () => {
        if (isMobile()) {
            setSidebarState(true);
        }
    });
});
