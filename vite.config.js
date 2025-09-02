// import { defineConfig } from 'vite';
// import laravel from 'laravel-vite-plugin';
// import tailwindcss from '@tailwindcss/vite';
//
// export default defineConfig({
//     plugins: [
//         laravel({
//             input: ['resources/css/app.css', 'resources/js/app.js'],
//             refresh: true,
//         }),
//         tailwindcss(),
//     ],
// });
// ...

import fs from 'fs';
import tailwindcss from "@tailwindcss/vite";
const host = 'bookreview.test';
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            // ...
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            detectTls: 'bookreview.test',
        }),
        tailwindcss(),
    ],
    // server: {
    //     host,
    //     hmr: {host,},
    //     https: {
    //         key: fs.readFileSync(`/path/to/${host}.key`),
    //         cert: fs.readFileSync(`/path/to/${host}.crt`),
    //     },
    //
    // }
});
