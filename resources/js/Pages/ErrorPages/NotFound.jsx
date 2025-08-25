import React from "react";

export default function NotFound() {
    return (
        <div className="d-flex flex-column justify-content-center align-items-center vh-100" style={{ backgroundColor: "var(--momentum-bg)", color: "var(--momentum-text)" }}>
            <h1 style={{ fontSize: "4rem", fontWeight: "bold" }}>404</h1>
            <h3 className="mb-3">Page Not Found</h3>
            <p className="text-muted" style={{ color: "var(--momentum-muted)" }}>
                The page you are looking for doesn’t exist or has been moved.
            </p>
            <a href="/public" className="btn btn-secondary mt-3">
                Go to Dashboard
            </a>
        </div>
    );
}
