// document.addEventListener("DOMContentLoaded", function() {

//     const navbar = document.getElementById('navbar');
//     const mobileMenu = document.querySelector('.mobile-menu');
//     const navLinks = document.querySelector('.nav-links');

//     /* Navbar scroll effect */
//     window.addEventListener('scroll', function() {
//         navbar.classList.toggle('scrolled', window.scrollY > 50);
//     });

//     /* Toggle mobile menu */
//     if (mobileMenu && navLinks) {
//         mobileMenu.addEventListener('click', function() {
//             navLinks.classList.toggle('active');
//         });
//     }

//     /* Close navbar when clicking link (Mobile only) */
//     document.querySelectorAll('.nav-links a').forEach(link => {
//         link.addEventListener('click', function() {
//             if (window.innerWidth <= 968) {
//                 navLinks.classList.remove('active');
//             }
//         });   
//     });

// });


document.addEventListener("DOMContentLoaded", function () {

    const navbar = document.getElementById("navbar");
    const topbutton2 = document.querySelector('.top-button2');
    const topbutton = document.querySelector('.top-button');
    const mobileMenu = document.querySelector(".mobile-menu");
    const navLinks = document.querySelector(".nav-links");

    window.addEventListener("scroll", function () { 
        navbar.classList.toggle("scrolled", window.scrollY > 50);
    });

    if (mobileMenu) {
        mobileMenu.addEventListener("click", function () {
            navLinks.classList.toggle("active");
        });
    }

    document.querySelectorAll(".nav-links a").forEach(link => {
        link.addEventListener("click", function () {
            navLinks.classList.remove("active");
        });
    });

});

