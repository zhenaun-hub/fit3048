document.addEventListener('DOMContentLoaded', () => {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');

    // Detect if on mobile
    const isMobile = window.innerWidth <= 768;

    if (isMobile) {
        sidebar.classList.add('d-none'); // Bootstrap hidden
        mainContent.style.marginLeft = '0';
        mainContent.style.width = '100%';
    } else {
        // Restore Sidebar State from Local Storage (desktop only)
        if (localStorage.getItem('sidebarState') === 'minimized') {
            sidebar.classList.add('minimized');
            mainContent.style.marginLeft = '60px';
            mainContent.style.width = 'calc(100% - 60px)';
        } else {
            sidebar.classList.remove('minimized');
            mainContent.style.marginLeft = '250px';
            mainContent.style.width = 'calc(100% - 250px)';
        }
    }

    sidebarToggle?.addEventListener('click', () => {
        sidebar.classList.toggle('minimized');

        if (sidebar.classList.contains('minimized')) {
            mainContent.style.marginLeft = '60px';
            mainContent.style.width = 'calc(100% - 60px)';
        } else {
            mainContent.style.marginLeft = '250px';
            mainContent.style.width = 'calc(100% - 250px)';
        }

        localStorage.setItem('sidebarState', sidebar.classList.contains('minimized') ? 'minimized' : 'expanded');
    });
});








