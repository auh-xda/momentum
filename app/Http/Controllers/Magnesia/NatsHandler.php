<?php

namespace App\Http\Controllers\Magnesia;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Magnesia\Helpers\Message;

class NatsHandler extends Controller
{

    private Message $message;

    private NatsEndpointController $endpoint;


    public function __construct($messageBag)
    {
        $this->message = new Message($messageBag);

        $this->endpoint =  new NatsEndpointController();
    }

    public function handlePayload(): void
    {
        if ($this->message->fake()) {
            return;
        }

        switch ($this->message->identifier()) {
            case 'intercept':
                $this->saveInterceptions();
                break;

            case 'power_info' :
                $this->handlePowerInfo();
                break;

            case 'installations' :
                $this->handleInstallations();
                break;

            case "services" :
                $this->handleServices();
                break;

            case "processes" :
                $this->handleProcesses();
                break;

            default :
                /** Mind your own bussiness */
        }
    }

    private function saveInterceptions()
    {
        $this->endpoint->setMessage($this->message)->create();
    }

    private function handlePowerInfo()
    {
        dump("saving power info");
    }

    private function handleInstallations()
    {
        dump("saving sw installations");
    }

    private function handleServices()
    {
        dump("saving services");
    }

    private function handleProcesses()
    {
        dump("saving processes");
    }
}

