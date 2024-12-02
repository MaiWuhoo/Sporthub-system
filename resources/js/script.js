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
const passwordToggles = document.querySelectorAll(".toggle-password");

// Loop through each toggle button
passwordToggles.forEach((toggle) => {
    toggle.addEventListener("click", function () {
        // Find the input associated with this toggle button
        const inputPassword = this.previousElementSibling; // Assumes the button is directly after the input
        const iconShowHide = this.querySelector("i");

        // If the password is currently hidden, show it
        if (inputPassword.type === "password") {
            inputPassword.type = "text";
            iconShowHide.classList.remove("fa-eye-slash"); // Change icon to "eye"
            iconShowHide.classList.add("fa-eye");
        } else {
            inputPassword.type = "password";
            iconShowHide.classList.remove("fa-eye"); // Change icon back to "eye-slash"
            iconShowHide.classList.add("fa-eye-slash");
        }
    });
});

// Styling for Input type=file
document
    .getElementById("choose_file_btn")
    .addEventListener("click", function () {
        document.getElementById("file_input").click();
    });

document.getElementById("file_input").addEventListener("change", function () {
    const fileName =
        this.files.length > 0 ? this.files[0].name : "Company Logo";
    document.getElementById("file_name").textContent = fileName;
});
