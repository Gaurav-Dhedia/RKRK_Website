// document.addEventListener("DOMContentLoaded", function () {

//     const container = document.querySelector('.container');

//     const registerBtn = document.querySelector('.register-btn');
//     const loginBtn = document.querySelector('.login-btn');

//     const headerLoginBtn = document.getElementById('headerLoginBtn');
//     const headerRegisterBtn = document.getElementById('headerRegisterBtn');

//     // =========================
//     // FORM SWITCH (register.php)
//     // =========================
//     if (registerBtn && container) {
//         registerBtn.addEventListener('click', () => {
//             container.classList.add('active');
//         });
//     }

//     if (loginBtn && container) {
//         loginBtn.addEventListener('click', () => {
//             container.classList.remove('active');
//         });
//     }

//     // =========================
//     // HEADER BUTTONS (ALL PAGES)
//     // =========================

//     if (headerRegisterBtn) {
//         headerRegisterBtn.addEventListener('click', () => {

//             if (container) {
//                 container.classList.add('active');
//             } else {
//                 window.location.href = "register.php?form=register";
//             }

//         });
//     }

//     if (headerLoginBtn) {
//         headerLoginBtn.addEventListener('click', () => {

//             if (container) {
//                 container.classList.remove('active');
//             } else {
//                 window.location.href = "register.php?form=login";
//             }

//         });
//     }

// });


// // ===============================
// // HAMBURGER MENU (IMPROVED)
// // ===============================
// function toggleMenu() {

//     const navLeft = document.querySelector(".nav-left");
//     const navBottom = document.querySelector(".nav-bottom");

//     // Toggle menu links
//     if (navLeft) {
//         navLeft.classList.toggle("active");
//     }

//     // OPTIONAL: show/hide search row in mobile
//     if (navBottom) {
//         navBottom.classList.toggle("active");
//     }
// }















document.addEventListener("DOMContentLoaded", function () {

    // =========================
    // REGISTER PAGE SWITCHING
    // =========================

    const container = document.querySelector('.container');

    const registerBtn = document.querySelector('.register-btn');
    const loginBtn = document.querySelector('.login-btn');

    const headerLoginBtn = document.getElementById('headerLoginBtn');
    const headerRegisterBtn = document.getElementById('headerRegisterBtn');

    // REGISTER PANEL
    if (registerBtn && container) {

        registerBtn.addEventListener('click', () => {
            container.classList.add('active');
        });

    }

    // LOGIN PANEL
    if (loginBtn && container) {

        loginBtn.addEventListener('click', () => {
            container.classList.remove('active');
        });

    }

    // =========================
    // HEADER LOGIN BUTTON
    // =========================

    if (headerLoginBtn) {

        headerLoginBtn.addEventListener('click', () => {

            if (container) {

                container.classList.remove('active');

            } else {

                window.location.href = "register.php?form=login";

            }

        });

    }

    // =========================
    // HEADER REGISTER BUTTON
    // =========================

    if (headerRegisterBtn) {

        headerRegisterBtn.addEventListener('click', () => {

            if (container) {

                container.classList.add('active');

            } else {

                window.location.href = "register.php?form=register";

            }

        });

    }

});


// ======================================
// LEFT MOBILE MENU
// ======================================

function toggleLeftMenu() {

    const navLeft = document.querySelector(".nav-left");

    if (navLeft) {
        navLeft.classList.toggle("active");
    }

}


// ======================================
// RIGHT MOBILE MENU
// ======================================

function toggleRightMenu() {

    const rightMenu = document.querySelector(".mobile-right-menu");

    if (rightMenu) {
        rightMenu.classList.toggle("active");
    }

}


// ======================================
// CLOSE MENUS WHEN CLICK OUTSIDE
// ======================================

document.addEventListener("click", function (event) {

    const navLeft = document.querySelector(".nav-left");
    const rightMenu = document.querySelector(".mobile-right-menu");

    const leftToggle = document.querySelector(".left-toggle");
    const rightToggle = document.querySelector(".right-toggle");

    // ================= LEFT MENU =================

    if (
        navLeft &&
        leftToggle &&
        !navLeft.contains(event.target) &&
        !leftToggle.contains(event.target)
    ) {
        navLeft.classList.remove("active");
    }

    // ================= RIGHT MENU =================

    if (
        rightMenu &&
        rightToggle &&
        !rightMenu.contains(event.target) &&
        !rightToggle.contains(event.target)
    ) {
        rightMenu.classList.remove("active");
    }

});