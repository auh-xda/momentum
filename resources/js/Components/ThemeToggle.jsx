import { useEffect, useState } from "react";

export default function ThemeToggle() {
    const [darkMode, setDarkMode] = useState(
        localStorage.getItem("theme") === "dark"
    );

    useEffect(() => {
        const body = document.getElementById("app-body");

        if (darkMode) {
            body.classList.add("bg-dark", "text-light");
            body.classList.remove("bg-light", "text-dark");
            localStorage.setItem("theme", "dark");
        } else {
            body.classList.add("bg-light", "text-dark");
            body.classList.remove("bg-dark", "text-light");
            localStorage.setItem("theme", "light");
        }
    }, [darkMode]);

    return (
        <div className="position-fixed top-0 end-0 m-3">
            <button
                className="btn btn-secondary"
                onClick={() => setDarkMode(!darkMode)}
            >
                {darkMode ? "Light Mode" : "Dark Mode"}
            </button>
        </div>
    );
}
