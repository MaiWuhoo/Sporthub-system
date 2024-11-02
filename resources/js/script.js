document.addEventListener("DOMContentLoaded", function () {
    const hamburger = document.getElementById("hamburger");
    const navMenu = document.getElementById("nav-menu");
    const header = document.getElementById("header");

    // Toggle nav menu on hamburger click
    hamburger.addEventListener("click", function () {
        hamburger.classList.toggle("hamburger-active");
        navMenu.classList.toggle("hidden");
    });

    // Close the nav menu when clicking outside of it
    window.addEventListener("click", function (e) {
        if (!hamburger.contains(e.target) && !navMenu.contains(e.target)) {
            hamburger.classList.remove("hamburger-active");
            navMenu.classList.add("hidden");
        }
    });

    // Make header fixed on scroll
    window.addEventListener("scroll", function () {
        if (window.scrollY > 50) {
            header.classList.add("bg-opacity-90", "shadow-md");
        } else {
            header.classList.remove("bg-opacity-90", "shadow-md");
        }
    });
});

// Show/Hide password
const confirmPassword = document.getElementById("confirm_password");
const buttonShowPassword = document.getElementById("show_hide_password");
const iconShowHide = document.getElementById("icon_password");

// Add event listener to the button for show/hide password
buttonShowPassword.addEventListener("click", function () {
    // If the password is currently hidden, show it
    if (confirmPassword.type === "password") {
        confirmPassword.type = "text";
        iconShowHide.classList.remove("fa-eye-slash"); // Change icon to "eye"
        iconShowHide.classList.add("fa-eye");
    } else {
        confirmPassword.type = "password";
        iconShowHide.classList.remove("fa-eye"); // Change icon back to "eye-slash"
        iconShowHide.classList.add("fa-eye-slash");
    }
});
