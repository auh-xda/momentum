import {
    PieChart,
    Pie,
    Cell,
    ResponsiveContainer,
    Label
} from "recharts";
import { FaBolt } from "react-icons/fa"; // Charging icon ⚡

export default function PowerStatus({ power }) {
    const data = [
        { name: "Used", value: power?.capacity || 0 },
        { name: "Remaining", value: 100 - (power?.capacity || 0) }
    ];

    // Dynamic colors (like battery indicator)
    const capacity = power?.capacity || 0;
    let batteryColor = "#00C49F"; // green
    if (capacity <= 50) batteryColor = "#FFD700"; // yellow
    if (capacity <= 20) batteryColor = "#FF4444"; // red

    const COLORS = [batteryColor, "#333"];

    return (
        <div className="card bg-secondary text-white border-0 shadow-sm small">
            <div className="card-body p-3">
                <h6 className="card-title mb-3">🔋 Power Status</h6>
                <div className="d-flex align-items-center justify-content-between">

                    {/* Left side - Battery info */}
                    <div className="text-start">
                        <p className="mb-1"><strong>Vendor:</strong> {power?.vendor || "Unknown"}</p>
                        <p className="mb-1"><strong>Model:</strong> {power?.model || "Unknown"}</p>
                        <p className="mb-1"><strong>Serial:</strong> {power?.serial || "N/A"}</p>
                        <p className="mb-0">
                            <strong>Status:</strong> {power?.status || "Unknown"}{" "}
                            {power?.status?.toLowerCase() === "charging" && (
                                <FaBolt className="text-warning ms-1" />
                            )}
                        </p>
                    </div>

                    {/* Right side - Pie chart */}
                    <div style={{ width: 120, height: 120 }}>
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
                                    {/* Capacity % in the middle */}
                                    <Label
                                        value={`${capacity}%`}
                                        position="center"
                                        fill="#fff"
                                        style={{
                                            fontSize: "0.85rem",
                                            fontWeight: "bold"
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
