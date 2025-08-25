import { useEffect, useState } from "react";
import PowerStatus from "../Components/PowerStatus.jsx";

export default function Dashboard({ power }) {
    const [isDark, setIsDark] = useState(false);

    useEffect(() => {
        // Check if body has 'bg-dark' class
        const body = document.getElementById("app-body");
        setIsDark(body.classList.contains("bg-dark"));
    }, []);

    // Set dynamic classes based on theme
    const containerClass = `d-flex flex-column vh-100 ${isDark ? "bg-dark text-light" : "bg-light text-dark"}`;
    const cardClass = `card border-0 shadow-sm small ${isDark ? "bg-secondary text-white" : "bg-light text-dark"}`;
    const tableClass = `table table-striped table-sm mb-0 ${isDark ? "table-dark" : "table-light"}`;

    return (
        <div className={containerClass}>
            {/* Navbar */}
            <nav className={`navbar navbar-expand ${isDark ? "navbar-dark border-bottom" : "navbar-light border-bottom"} px-3`}>
                <span className="navbar-brand fw-bold">Momentum</span>
            </nav>

            {/* Page Content */}
            <div className="container-fluid p-3">
                <div className="row g-3">
                    {/* Power */}
                    <div className="col-sm-6 col-md-3">
                        <PowerStatus power={power} />
                    </div>

                    {/* CPU */}
                    <div className="col-sm-6 col-md-3">
                        <div className={cardClass}>
                            <div className="card-body p-3">
                                <h6 className="card-title mb-1">🖥️ CPU Usage</h6>
                                <p className="mb-0 fw-semibold">45%</p>
                            </div>
                        </div>
                    </div>

                    {/* Memory */}
                    <div className="col-sm-6 col-md-3">
                        <div className={cardClass}>
                            <div className="card-body p-3">
                                <h6 className="card-title mb-1">💾 Memory Usage</h6>
                                <p className="mb-0 fw-semibold">3.2 GB / 8 GB</p>
                            </div>
                        </div>
                    </div>

                    {/* Disk */}
                    <div className="col-sm-6 col-md-3">
                        <div className={cardClass}>
                            <div className="card-body p-3">
                                <h6 className="card-title mb-1">📂 Disk Usage</h6>
                                <p className="mb-0 fw-semibold">120 GB / 500 GB</p>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Interfaces Section */}
                <div className={cardClass + " mt-3"}>
                    <div className="card-body p-3">
                        <h6 className="card-title mb-2">🌐 Interfaces</h6>
                        <table className={tableClass}>
                            <thead>
                            <tr>
                                <th>Name</th>
                                <th>IP</th>
                                <th>Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>eth0</td>
                                <td>192.168.1.10</td>
                                <td><span className="badge bg-success">Up</span></td>
                            </tr>
                            <tr>
                                <td>wlan0</td>
                                <td>192.168.1.11</td>
                                <td><span className="badge bg-danger">Down</span></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    );
}
