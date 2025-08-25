import {
    PieChart,
    Pie,
    Cell,
    ResponsiveContainer,
    Label
} from "recharts";

export default function CpuUsage({ cpu }) {
    const data = [
        { name: "Used", value: cpu?.overall_usage || 0 },
        { name: "Remaining", value: 100 - (cpu?.overall_usage || 0) }
    ];

    // Dynamic colors (like battery indicator)
    const capacity = cpu?.overall_usage || 0;
    let batteryColor = "#00C49F"; // green
    if (capacity <= 50) batteryColor = "#FFD700"; // yellow
    if (capacity <= 20) batteryColor = "#FF4444"; // red

    const COLORS = [batteryColor, "#333"];

    return (
        <div className="card bg-secondary text-white border-0 shadow-sm small">
            <div className="card-body p-3">
                <h6 className="card-title mb-3">🖥️ CPU Usage</h6>
                <div className="row d-flex align-items-center justify-content-between">

                    {/* Left side - Battery info */}
                    <div className="text-start col-md-6" style={{maxWidth: "100%"}}>
                        <p className="mb-1"><strong>Manufacturer :</strong> {cpu.manufacturer}</p>
                        <p className="mb-1"><strong>Model:</strong> {cpu?.model || "Unknown"}</p>
                        <p className="mb-1"><strong>Cores:</strong> {cpu?.cores || "N/A"}</p>
                        <p className="mb-1"><strong>Hyper thread :</strong> {cpu?.hyperthread ? "Yes" : "No"}</p>
                    </div>

                    {/* Right side - Pie chart */}
                    <div className="col-md-6" style={{height: 120}}>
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
