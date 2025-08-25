import './bootstrap';
import 'bootstrap/dist/css/bootstrap.min.css';

import React from 'react';
import { createRoot } from 'react-dom/client';
import { createInertiaApp } from '@inertiajs/react';
import ThemeToggle from './Components/ThemeToggle';
import NotFound from "./Pages/ErrorPages/NotFound.jsx";

// import all pages dynamically (nested folders supported)
const pages = import.meta.glob('./Pages/**/*.jsx');

createInertiaApp({
    resolve: name => {
        const page = pages[`./Pages/${name}.jsx`];
        if (!page) {
            console.warn(`Page ${name} not found, redirecting to dashboard`);
            alert(`Page ${name} not found, redirecting to 404`);
            return pages['./Pages/ErrorPages/NotFound.jsx'](); // fallback to 404 page
        }
        return page();
    },
    setup({ el, App, props }) {
        const root = createRoot(el);

        root.render(
            <>
                {/* Global Theme Toggle */}
                <ThemeToggle />

                {/* Inertia App */}
                <App {...props} />
            </>
        );
    },
});
