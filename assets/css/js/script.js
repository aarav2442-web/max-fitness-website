
// MAX FITNESS - Main JavaScript

document.addEventListener("DOMContentLoaded", function () {

    // Close mobile navigation after clicking a link

    const navLinks = document.querySelectorAll(
        ".navbar-nav .nav-link, .navbar-nav .btn"
    );

    const navbarMenu = document.getElementById("mainNavbar");

    navLinks.forEach(function (link) {

        link.addEventListener("click", function () {

            if (
                navbarMenu &&
                navbarMenu.classList.contains("show")
            ) {
                const menu = bootstrap.Collapse.getInstance(navbarMenu);

                if (menu) {
                    menu.hide();
                }
            }

        });

    });

});
