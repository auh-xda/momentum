<?php

namespace App\Console\Commands;

use App\Http\Controllers\Magnesia\MagnesiaHandler;
use Basis\Nats\Client;
use Basis\Nats\Configuration;
use Basis\Nats\Message\Payload;
use Illuminate\Console\Command;

class NatsListen extends Command
{
    protected $signature = 'nats:listen';

    protected $description = 'Listen to NATS messages from agents';

    public function handle()
    {
        $this->info("Connecting to NATS...");

        $config = new Configuration([
            'host' => '127.0.0.1',
            'port' => 4222,
            'timeout' => 2,
            'reconnect' => true,
            'verbose' => true,
        ]);

        $client = new Client($config);

        $this->info("Connected. Subscribing to channels...");

        $client->subscribe(">", $this->afterSubscribe());

        $this->info("Listening for messages...");

        while (true) {
            $client->process();
            usleep(100000);
        }
    }


    private function afterSubscribe(): \Closure
    {
        return function (Payload $msg) {
            $message = json_decode($msg->body, true);

            if ($message) {
                try {
                    (new MagnesiaHandler($message))->handlePayload();
                } catch (\Exception $exception) {
                    dd($exception);
                }
            }
        };
    }

}
