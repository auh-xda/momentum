import { useEffect, useState } from "react";

export default function AppLayout({ children }) {
    const [dark, setDark] = useState(
        localStorage.getItem("theme") === "dark"
    );

    useEffect(() => {
        if (dark) {
            document.documentElement.classList.add("dark");
            localStorage.setItem("theme", "dark");
        } else {
            document.documentElement.classList.remove("dark");
            localStorage.setItem("theme", "light");
        }
    }, [dark]);

    return (
        <div className="min-h-screen bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors">
            {/* Header */}
            <header className="p-4 flex justify-between items-center border-b dark:border-gray-700">
                <h1 className="text-xl font-bold">Momentum</h1>
                <button
                    onClick={() => setDark(!dark)}
                    className="px-3 py-1 rounded-lg border dark:border-gray-600"
                >
                    {dark ? "☀️ Light" : "🌙 Dark"}
                </button>
            </header>

            {/* Page Content */}
            <main className="p-6">{children}</main>
        </div>
    );
}
