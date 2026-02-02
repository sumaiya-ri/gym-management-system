/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./index.php",
        "./login.php",
        "./register.php",
        "./app/Views/**/*.php",      // <--- Critical update
        "./app/Controllers/**/*.php",  // In case you have HTML strings here
        "./app/models/**/*.php",
        "./api/**/*.php",

    ],
    theme: {
        extend: {},
    },
    plugins: [],
}