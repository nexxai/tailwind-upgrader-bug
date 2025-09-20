import forms from "@tailwindcss/forms";

/** @type {import("tailwindcss").Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/css/*.css",
        "./vendor/filament/**/*.blade.php",
        "./resources/**/*.blade.php",
        "./resources/js/**/*.jsx",
        "./app/Filament/**/*.php",
        "./node_modules/flowbite/**/*.js",
    ],

    safelist: ["h-48"],
    theme: {
        extend: {
            fontFamily: {
                sans: "Inter",
            },
            listStyleType: {
                roman: "lower-roman",
                alpha: "lower-alpha",
            },
        },
    },

    plugins: [forms, require("flowbite/plugin")],
};
