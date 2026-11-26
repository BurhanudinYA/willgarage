document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('wgSidebar');
    const toggleBtn = document.getElementById('wgSidebarToggle');
    const closeBtn = document.getElementById('wgSidebarClose');
    const backdrop = document.getElementById('wgSidebarBackdrop');

    const openSidebar = function () {
        if (!sidebar) return;
        sidebar.classList.add('is-open');
        if (backdrop) backdrop.classList.add('is-open');
    };

    const closeSidebar = function () {
        if (!sidebar) return;
        sidebar.classList.remove('is-open');
        if (backdrop) backdrop.classList.remove('is-open');
    };

    if (toggleBtn) toggleBtn.addEventListener('click', openSidebar);
    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    if (backdrop) backdrop.addEventListener('click', closeSidebar);
});
