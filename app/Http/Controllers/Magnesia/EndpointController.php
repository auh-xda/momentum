<?php

namespace App\Http\Controllers\Magnesia;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Magnesia\Helpers\Message;
use App\Models\Clients;
use App\Models\Endpoint;

class EndpointController extends Controller
{

    private Message $message;


    public function v($key = null)
    {
        return !$key ? $this->message->body() : $this->message->value($key);
    }

    public function setMessage(Message $message): static
    {
        $this->message = $message;

        return $this;
    }

    public function create()
    {
        $macAddress = (collect($this->v('interfaces'))->pluck('mac')->toArray());

        $existing = Endpoint::whereAny([
            ['uuid' => $this->message->uuid()],
            ['host_id' => $this->v('host_id')],
            ['serial_number' => $this->v('product_serial')]
        ])->orWhereIn('mac_address', $macAddress)->exists();

        if ($existing) {
            $this->handleRegularUpdates();
        } else {
            $e = $this->createNewEndPoint($macAddress);
        }

        dd("new endpoint created, Name as ". $e->hostname);

    }

    private function createNewEndPoint($macAddress): Endpoint
    {
        $endpoint = new Endpoint([
            'uuid' => $this->message->uuid(),
            'host_id' => $this->v('host_id'),
            'hostname' => $this->v('hostname'),
            'serial_number' => $this->v('product_serial'),
            'mac_address' => $macAddress[0],
            'organization_id' => Clients::where('client_id', $this->message->client())
                ->first()->organization()->first()->id,
        ]);

        $endpoint->save();

        return $endpoint->refresh();
    }
}

