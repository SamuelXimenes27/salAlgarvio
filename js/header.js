document.addEventListener('DOMContentLoaded', function () {
    const logoutBtnMobile = document.getElementById('logout-btn-mobile');
    if (logoutBtnMobile) {
        logoutBtnMobile.addEventListener('click', function (e) {
            e.preventDefault();
            fetch('auth/logout.php')
                .then(() => {
                    window.location.href = 'index.php';
                });
        });
    }

    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('#navbarMain');

    if (navbarCollapse && navbarToggler) {
        const navItems = navbarCollapse.querySelectorAll('.nav-link:not(.dropdown-toggle)');
        navItems.forEach(item => {
            item.addEventListener('click', function () {
                const bsCollapse = new bootstrap.Collapse(navbarCollapse, {
                    toggle: false
                });
                if (navbarCollapse.classList.contains('show')) {
                    bsCollapse.hide();
                }
            });
        });

        const dropdownItems = navbarCollapse.querySelectorAll('.dropdown-menu .dropdown-item');
        dropdownItems.forEach(item => {
            item.addEventListener('click', function () {
                const bsCollapse = new bootstrap.Collapse(navbarCollapse, {
                    toggle: false
                });
                if (navbarCollapse.classList.contains('show')) {
                    bsCollapse.hide();
                }
            });
        });
    }
});
