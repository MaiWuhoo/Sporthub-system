import defaultTheme from "tailwindcss/defaultTheme";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
                acme: ["Acme", "sans-serif"], // Nama font
                dmsans: ["DM Sans", "sans-serif"],
                alatsi: ["Alatsi", "sans-serif"],
                akshar: ["Akshar", "sans-serif"],
                jktsans: ["Plus Jakarta Sans", "sans-serif"],
                opensans: ["Open Sans", "sans-serif"],
                bebasneue: ["Bebas Neue", "sans-serif"],
                Raleway: ["Raleway", "sans-serif"],
            },
            colors: {
                darkblue: "#0a075f",
                lightgrey: "#D9D9D9",
                brownblack: "#212121",
                darkgrey: "#595959",
            },
            screens: {
                xss: "360px", // Extra small devices
                xssm: "554px", // Extra small medium devices
                smm: "640px", // Small devices
                mdd: "768px", // Medium devices
                lgg: "1024px", // Large devices
                lggx: "1160px", // Large devices extra
                xll: "1280px", // Extra large devices
                "2xll": "1536px", // Double extra large devices
                "3xll": "1920px", // Triple extra large devices
            },
            animation:{
                marquee: "marquee 20s linear infinite",
            },
            keyframes: {
                marquee: {
                    "0%": {transform: "translateX(100%)"},
                    "100%": { transform: "translateX(-100%)" },
                },
            },
        },
    },
    plugins: [],
};
