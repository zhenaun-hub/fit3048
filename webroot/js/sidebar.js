document.addEventListener('DOMContentLoaded', () => {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');

    if (sidebar && mainContent && sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('minimized');

            if (sidebar.classList.contains('minimized')) {
                // ✅ Adjust margin and width when sidebar is minimized
                mainContent.style.marginLeft = '60px';
                mainContent.style.width = 'calc(100% - 60px)';
            } else {
                // ✅ Adjust margin and width when sidebar is expanded
                mainContent.style.marginLeft = '250px';
                mainContent.style.width = 'calc(100% - 250px)';
            }
        });

        // ✅ Ensure initial state is consistent
        if (sidebar.classList.contains('minimized')) {
            mainContent.style.marginLeft = '60px';
            mainContent.style.width = 'calc(100% - 60px)';
        } else {
            mainContent.style.marginLeft = '250px';
            mainContent.style.width = 'calc(100% - 250px)';
        }
    }
});






