function formatBytes(bytes) {
    if (bytes === 0) return "0 B";
    const k = 1024;
    const sizes = ["B", "KB", "MB", "GB", "TB"];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return `${(bytes / Math.pow(k, i)).toFixed(2)} ${sizes[i]}`;
}

export default function DiskSpaceStatus({ disks }) {
    if (!disks || disks.length === 0) {
        return (
            <div className="card bg-secondary text-white border-0 shadow-sm small p-3">
                <p>No disk information available</p>
            </div>
        );
    }


    return (
        <div className="card bg-secondary text-white border-0 shadow-sm small">
            <div className="card-body p-3">
                <h6 className="card-title mb-3"> 📂 Disk Usage </h6>
                {disks.map((disk) => {
                    const usage = disk.current_usage;
                    if (!usage) return null;

                    const percent =
                        parseFloat(usage.percent) ||
                        ((usage.used / usage.total) * 100).toFixed(2);

                    // Color logic for progress bar
                    let barColor = "bg-green-500";
                    if (percent > 70) barColor = "bg-yellow-500";
                    if (percent > 90) barColor = "bg-red-500";

                    return (
                        <div className="card-body" key={disk.id ?? `${disk.device}-${index}`} >
                            <div>
                                <span>💽 <b> {disk.mountpoint} </b> </span>
                                <span className="text-sm text-gray-300">
                                    ({percent}%)
                                </span>
                            </div>

                            {/* Native progress bar */}
                            <progress
                                value={usage.used}
                                max={usage.total}
                                className="w-full h-4 [&::-webkit-progress-bar]:bg-gray-200
                                       [&::-webkit-progress-value]:bg-blue-500
                                       [&::-moz-progress-bar]:bg-blue-500 rounded"
                            ></progress>

                            {/* Free space info */}
                            <div className="text-xs text-gray-600">
                                {formatBytes(usage.free)} free of{" "}
                                {formatBytes(usage.total)}
                            </div>
                        </div>
                    );
                })}
            </div>
        </div>
    );
}
