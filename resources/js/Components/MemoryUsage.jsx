import { useEffect, useState } from "react";
import { PieChart, Pie, Cell, ResponsiveContainer, Label } from "recharts";
import {FaBolt} from "react-icons/fa";

function formatBytes(bytes) {
    if (!bytes) return "0 B";
    const k = 1024;
    const sizes = ["B", "KB", "MB", "GB", "TB"];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return `${(bytes / Math.pow(k, i)).toFixed(2)} ${sizes[i]}`;
}

export default function MemoryStatus({ memory }) {
    const [usedPercent, setUsedPercent] = useState(0);

    useEffect(() => {
        if (memory?.used !== undefined && memory?.total !== undefined) {
            const percent = memory.usage_percent
                ? parseFloat(memory.usage_percent)
                : ((memory.used / memory.total) * 100).toFixed(2);
            setUsedPercent(percent);
        }
    }, [memory]);

    if (!memory) {
        return (
            <div className="card bg-secondary text-white border-0 shadow-sm small">
                <div className="card-body p-3 flex justify-center items-center">
                    <p className="text-gray-500">Loading memory info...</p>
                </div>
            </div>
        );
    }

    const data = [
        { name: "Used", value: usedPercent },
        { name: "Free", value: 100 - usedPercent },
    ];

    const COLORS = ["#f87171", "#333"]; // red for used, dark gray for free

    return (
        <div className="card bg-secondary text-white border-0 shadow-sm small">
            <div className="card-body p-3">
                <h6 className="card-title mb-3">💾 Memory Usage</h6>
                <div className="d-flex align-items-center justify-content-between">

                    {/* Left side - Battery info */}
                    <div className="text-start">
                        <p className="mb-1"><strong>Total:</strong> {formatBytes(memory.total)}</p>
                        <p className="mb-1"><strong>Used:</strong> {formatBytes(memory.used)}</p>
                        <p className="mb-1"><strong>Free:</strong> {formatBytes(memory.free)}</p>
                    </div>

                    {/* Right side - Pie chart */}
                    <div style={{width: 120, height: 120}}>
                        <ResponsiveContainer>
                            <PieChart>
                                <Pie
                                    data={data}
                                    cx="50%"
                                    cy="50%"
                                    innerRadius={35}
                                    outerRadius={55}
                                    paddingAngle={2}
                                    dataKey="value"
                                >
                                    {data.map((entry, index) => (
                                        <Cell
                                            key={`cell-${index}`}
                                            fill={COLORS[index % COLORS.length]}
                                        />
                                    ))}
                                    {/* Usage % in the center */}
                                    <Label
                                        value={`${usedPercent.toFixed(0)}%`}
                                        position="center"
                                        fill="#fff"
                                        style={{
                                            fontSize: "0.85rem",
                                            fontWeight: "bold",
                                        }}
                                    />
                                </Pie>
                            </PieChart>
                        </ResponsiveContainer>
                    </div>
                </div>
            </div>
        </div>
    );
}
