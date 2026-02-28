function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const main = document.querySelector('.main');

    sidebar.classList.toggle('closed');
    main.classList.toggle('expanded');
}