<?php


namespace App\Http\Controllers\Momentum;

use App\Http\Controllers\Controller;
use App\Models\Endpoint;


class EndpointController extends Controller
{
    public function endpointDashboard($uuid)
    {
        $endpoint = Endpoint::with([
            'interface.ips', 'memory', 'disk.currentUsage',
            'powerCurrent.statusCurrent',
            'cpuCurrent.usageCurrent'
        ])->where('uuid', $uuid)->first();

        if (!$endpoint) {
            return errorResponse('Endpoint not found', 404);
        }

        $cpuInfo = $endpoint->cpuCurrent->usageCurrent->where('core_index', 0)->value('usage_percent');

        return inertia('Dashboard', [
            'power' => $endpoint->powerCurrent->only(['vendor', 'model', 'serial']) +
                optional($endpoint->powerCurrent->statusCurrent)->only(['status', 'capacity']),
            'memory' => $endpoint->memory,
            'disks' => $endpoint->disk->toArray(),
            'cpu' => $endpoint->cpuCurrent->toArray() + ['overall_usage' => (float)$cpuInfo],
            'interfaces' => $endpoint->interface->toArray()
        ]);
    }

    public function homePage()
    {
        return inertia('Momentum');
    }

    public function endpointList()
    {
        $endpoints = Endpoint::paginate(10);

        return inertia('EndpointList', [
            'endpoints' => $endpoints,
        ]);
    }
}
