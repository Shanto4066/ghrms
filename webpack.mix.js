const mix = require("laravel-mix");
require("laravel-mix-purgecss");

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel applications. By default, we are compiling the CSS
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js("resources/js/side-menu.js", "public/dist/js")
    .js("resources/js/ckeditor-classic.js", "public/dist/js")
    .js("resources/js/ckeditor-inline.js", "public/dist/js")
    .js("resources/js/ckeditor-balloon.js", "public/dist/js")
    .js("resources/js/ckeditor-balloon-block.js", "public/dist/js")
    .js("resources/js/ckeditor-document.js", "public/dist/js");
mix.sass("resources/sass/app.scss", "public/dist/css")
    .options({
        processCssUrls: false,
    })
    .autoload({
        "cash-dom": ["cash"],
    })
    .purgeCss({
        content: [
            "./src/**/*.{php,html,js,jsx,ts,tsx,vue}",
            "./resources/**/*.{php,html,js,jsx,ts,tsx,vue}",
            "./node_modules/*.{php,html,js,jsx,ts,tsx,vue}",
            "./*.html",
        ],
        safelist: {
            deep: [/^fc-/, /fc$/],
        },
    })
    .browserSync({
        proxy: "http://127.0.0.1:8000",
        files: ["resources/**/*.*"],
    });
