$(document).ready(function () {
    const $hamburger = $("#hamburger");
    const $navMenu = $("#nav-menu");
    const $header = $("#header");

    // Toggle nav menu on hamburger click
    $hamburger.on("click", function () {
        $(this).toggleClass("hamburger-active");
        $navMenu.toggleClass("hidden");
    });

    // Close the nav menu when clicking outside of it
    $(window).on("click", function (e) {
        if (
            !$hamburger.is(e.target) &&
            !$navMenu.is(e.target) &&
            !$navMenu.has(e.target).length
        ) {
            $hamburger.removeClass("hamburger-active");
            $navMenu.addClass("hidden");
        }
    });

    // Make header fixed on scroll
    $(window).on("scroll", function () {
        if ($(this).scrollTop() > 50) {
            $header.addClass("bg-opacity-90 shadow-md");
        } else {
            $header.removeClass("bg-opacity-90 shadow-md");
        }
    });
});
