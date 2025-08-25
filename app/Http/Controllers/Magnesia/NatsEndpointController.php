<?php

namespace App\Http\Controllers\Magnesia;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Magnesia\Helpers\Message;
use App\Http\Controllers\Magnesia\Helpers\MessageParser;
use App\Models\OrgClients;
use App\Models\Endpoint;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;

class NatsEndpointController extends Controller
{

    private Message $message;


    public function v($key = null, $ignore = [])
    {
        return !$key ? $this->message->body() : $this->message->value($key, $ignore);
    }

    public function setMessage(Message $message): static
    {
        $this->message = $message;

        return $this;
    }

    public function create(): void
    {
        $macAddress = (collect($this->v('interfaces'))->pluck('mac')->toArray());

        $endpoint = Endpoint::whereAny([
            ['uuid' => $this->message->uuid()],
            ['host_id' => $this->v('host_id')],
            ['serial_number' => $this->v('product_serial')]
        ])->orWhereIn('mac_address', $macAddress)->first();

        if (!$endpoint) {
            $endpoint = $this->createNewEndPoint($macAddress);
        }

        $this->saveEndpointPowerInfo($endpoint);

        $this->saveEndpointMemoryInfo($endpoint);

        $this->saveEndpointDiskInfo($endpoint);

        $this->handleEndpointCpuInfo($endpoint);

        $this->handleEndpointInterfaces($endpoint);
    }

    private function createNewEndPoint($macAddress): Endpoint
    {
        $endpoint = new Endpoint([
            'uuid' => $this->message->uuid(),
            'host_id' => $this->v('host_id'),
            'hostname' => $this->v('hostname'),
            'serial_number' => $this->v('product_serial'),
            'mac_address' => $macAddress[0],
            'public_ip' => $this->v('public_ip'),
            'os' => $this->v('os'),
            'os_version' => $this->v('os_version'),
            'boot_time' => $this->v('boot_time'),
            'uptime' => $this->v('uptime'),
            'family' => $this->v('family'),
            'organization_id' => OrgClients::where(
                    'client_id', $this->message->client()
                )->first()?->organization()?->value('id') ?? 1,
        ]);

        $endpoint->save();

        return $endpoint->refresh();
    }


    private function saveEndpointMemoryInfo($endpoint): void
    {
        $endpoint->memory()->create($this->v('memory'));
    }

    private function saveEndpointDiskInfo($endpoint): void
    {
        foreach ($this->v('disks') as $disk) {
            $endpointDisk = $endpoint->disk()->updateOrCreate(Arr::only($disk, ['device', 'mountpoint','fstype']));
            $endpointDisk->usage()->create(Arr::only($disk, ['total', 'used', 'free', 'usage_percent']));
        }
    }

    private function saveEndpointPowerInfo($endpoint): void
    {
        $p = $endpoint->power()->updateOrcreate($this->v('power', ['status', 'capacity']));

        $p->status()->create(Arr::only($this->v('power'), ['status', 'capacity']));
    }

    private function handleEndpointCpuInfo($endpoint) : void
    {
        $endpoint->cpu()->updateOrCreate($this->v('cpu', ['usage_per_core', 'overall_usage']));

        $cpu = $endpoint->cpu()->first();

        $usages[] = ['core_index' => 0, 'usage_percent' => $this->v('cpu.overall_usage')];

        foreach ($this->v('cpu.usage_per_core') as $i => $value) {
            $usages[] = ['core_index' => $i + 1, 'usage_percent' => $value];
        }

        $cpu->usage()->createMany($usages);
    }

    private function handleEndpointInterfaces($endpoint) : void
    {

        foreach ($this->v('interfaces') as $interface) {
            $i = $endpoint->interface()->updateOrcreate(['name' => $interface['name']], ['mac' => $interface['mac']]);

            if (!$interface['ip_addresses']) {
                continue;
            }

            foreach ($interface['ip_addresses'] as $ip) {
                $i->ips()->updateOrcreate(['ip_address' => $ip]);
            }
        }
    }

    public function getInfo($uuid): JsonResponse
    {
        $relations = ['interface', 'memory', 'disk.currentUsage', 'powerCurrent.statusCurrent', 'cpuCurrent'];

        return successResponse('', Endpoint::with($relations)->where('uuid', $uuid)->firstOr(function () use ($uuid, $relations) {
            throw new HttpResponseException(errorResponse('endpoint not found'));
        }));
    }
}

