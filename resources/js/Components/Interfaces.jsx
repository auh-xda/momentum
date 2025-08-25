export default function NetworkInterfaces({ interfaces }) {
    console.log(interfaces[0].ips[0].ip_address);
    if (!interfaces || interfaces.length === 0) return null;

    return (
        <div className="card bg-secondary text-white border-0 shadow-sm small">
            <div className="card-body p-3">
                <h6 className="card-title mb-3">🌐 Interfaces</h6>
            </div>
        </div>
    );
}
