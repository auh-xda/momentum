<?php

namespace App\Http\Controllers\Magnesia\Helpers;

use App\Http\Controllers\Controller;

class Message extends Controller {

    private array $message;

    public MessageParser $parsed;

    private static array $knownKeys = [
        'magnesia_uuid', 'magnesia_payload', 'magnesia_payload'
    ];

    public function __construct(array $message)
    {
        $this->message = $message;

        $this->parsed = (new MessageParser())->parse($this->body());

        return $this;
    }

    public function client(): string
    {
        return $this->message['magnesia_client_id'];
    }

    public function value($key, $ignore)
    {
        return $this->parsed->value($key, $ignore);
    }

    public function body()
    {
        return $this->message['magnesia_payload'];
    }

    public function uuid()
    {
        return $this->message['magnesia_uuid'];
    }

    public function identifier()
    {
        return $this->message['magnesia_type'];
    }

    public function perfect(): bool
    {
        foreach (self::$knownKeys as $key) {
            if (!array_key_exists($key, $this->message)) {
                return false;
            }
        }

        return true;
    }

    public function fake(): bool
    {
        return !$this->perfect();
    }

    public function ignore() : void
    {

    }
}
