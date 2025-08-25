import { useEffect, useState } from "react";
import PowerStatus from "../Components/PowerStatus.jsx";
import MemoryStatus from "../Components/MemoryUsage.jsx";
import DiskSpaceStatus from "../Components/DiskSpace.jsx";
import CpuUsage from "../Components/CpuUsage.jsx";
import NetworkInterfaces from "../Components/Interfaces.jsx";

export default function Dashboard({ power, memory, disks, cpu, interfaces }) {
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
                    <div className="col-sm-6 col-md-4">
                        <PowerStatus power={power}/>
                    </div>

                    {/* Memory */}
                    <div className="col-sm-6 col-md-4">
                        <MemoryStatus memory={memory}></MemoryStatus>
                    </div>

                    {/* Cpu */}
                    <div className="col-sm-6 col-md-4">
                        <CpuUsage cpu={cpu}></CpuUsage>
                    </div>


                    {/* Disk */}
                    <div className="col-sm-6 col-md-4">
                        <DiskSpaceStatus disks={disks}></DiskSpaceStatus>
                    </div>

                    {/* Interfaces */}
                    <div className="col-sm-6 col-md-4">
                        <NetworkInterfaces interfaces={interfaces}></NetworkInterfaces>
                    </div>
                </div>
            </div>
        </div>
    );
}
