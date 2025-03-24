document.addEventListener('DOMContentLoaded', () => {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');

    sidebarToggle.addEventListener('click', () => {
        sidebar.classList.toggle('minimized');

        if (sidebar.classList.contains('minimized')) {
            // Adjust main content when sidebar is minimized
            mainContent.style.marginLeft = '60px';
            mainContent.style.width = 'calc(100% - 60px)';
        } else {
            // Adjust main content when sidebar is expanded
            mainContent.style.marginLeft = '250px';
            mainContent.style.width = 'calc(100% - 250px)';
        }

        // Save state in local storage
        localStorage.setItem('sidebarState', sidebar.classList.contains('minimized') ? 'minimized' : 'expanded');

    });

    // Restore Sidebar State from Local Storage
    if (localStorage.getItem('sidebarState') === 'minimized') {
        sidebar.classList.add('minimized');
        mainContent.style.marginLeft = '60px';
        mainContent.style.width = 'calc(100% - 60px)';
    } else {
        sidebar.classList.remove('minimized');
        mainContent.style.marginLeft = '250px';
        mainContent.style.width = 'calc(100% - 250px)';
    }
});







