document.addEventListener('DOMContentLoaded', () => {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');
    const stockManagementSubmenu = document.getElementById('stockManagementSubmenu');

    sidebarToggle.addEventListener('click', () => {
        sidebar.classList.toggle('minimized');

        if (sidebar.classList.contains('minimized')) {
            // ✅ Adjust margin when sidebar is minimized
            mainContent.style.marginLeft = '60px';
            stockManagementSubmenu.classList.remove('show'); // ✅ Close dropdown when minimized
        } else {
            // ✅ Adjust margin when sidebar is expanded
            mainContent.style.marginLeft = '250px';
        }
    });

    // ✅ Toggle dropdown visibility
    document.getElementById('stockManagementToggle').addEventListener('click', () => {
        stockManagementSubmenu.classList.toggle('show');
    });
});






