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

        match ($this->message->identifier()) {
            'intercept' => $this->endpoint
                ->setMessage($this->message)
                ->create(),

            default => $this->message->ignore()
        };
    }
}

