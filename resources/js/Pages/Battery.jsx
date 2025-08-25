import { useEffect, useState } from "react";
import { PieChart, Pie, Cell, Tooltip } from "recharts";
import { Card, CardContent } from "@/components/ui/card";

export default function BatteryStatus({ power }) {
    const [data, setData] = useState([]);

    useEffect(() => {
        if (power?.capacity !== undefined) {
            setData([
                { name: "Battery", value: power.capacity },
                { name: "Used", value: 100 - power.capacity },
            ]);
        }
    }, [power]);

    const charging = power?.status?.toLowerCase() === "charging";
    const percentage = power?.capacity ?? 0;

    // Color logic
    const COLORS = [
        charging
            ? "#4ade80" // green when charging
            : percentage > 30
                ? "#facc15" // yellow
                : "#f87171", // red low
        "#e5e7eb", // gray empty portion
    ];

    return (
        <Card className="w-64 shadow-lg rounded-2xl p-4">
            <CardContent className="flex flex-col items-center">
                <h2 className="text-lg font-semibold mb-2">Battery Status</h2>
                <PieChart width={180} height={180}>
                    <Pie
                        data={data}
                        cx="50%"
                        cy="50%"
                        innerRadius={50}
                        outerRadius={70}
                        startAngle={90}
                        endAngle={-270}
                        paddingAngle={2}
                        dataKey="value"
                    >
                        {data.map((_, index) => (
                            <Cell
                                key={`cell-${index}`}
                                fill={COLORS[index % COLORS.length]}
                            />
                        ))}
                    </Pie>
                    <Tooltip />
                </PieChart>

                <div className="text-center mt-2">
                    <p className="text-2xl font-bold">{percentage}%</p>
                    <p
                        className={`text-sm ${
                            charging
                                ? "text-green-600"
                                : percentage > 30
                                    ? "text-yellow-600"
                                    : "text-red-600"
                        }`}
                    >
                        {power?.status}
                    </p>
                </div>
            </CardContent>
        </Card>
    );
}
