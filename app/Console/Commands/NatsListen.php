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
        $jsonData = '"{\"magnesia_client_id\":\"W4QGrhA2OBnjNIkvyLM3hWGvtSQtk1EhBAUp9PFVf5qqiXn\",\"magnesia_uuid\":\"6b15f066-498e-4225-868b-b7695aec8c6e\",\"magnesia_type\":\"intercept\",\"magnesia_payload\":{\"version\":\"0.1.0\",\"product_serial\":\"33710/21Y300690\",\"hostname\":\"Mi-Notebook-Pro\",\"public_ip\":\"49.36.193.184\",\"os\":\"linux\",\"os_version\":\"22.04\",\"uptime\":141132,\"boot_time\":1755785834,\"host_id\":\"20211112-70a6-cccc-6983-70a6cccc6987\",\"family\":\"debian\",\"interfaces\":[{\"name\":\"wlp0s20f3\",\"mac\":\"70:a6:cc:cc:69:83\",\"ip_addresses\":[\"192.168.3.53\"]}],\"power\":{\"vendor\":\"SCUD\",\"model\":\"R14B02W\",\"serial\":\"MB100000005AE19D05V1\",\"status\":\"Discharging\",\"capacity\":\"45\"},\"memory\":{\"total\":16542621696,\"used\":8274251776,\"free\":797790208,\"usage_percent\":50.01777788342166},\"disks\":[{\"device\":\"/dev/nvme0n1p11\",\"mountpoint\":\"/\",\"fstype\":\"ext4\",\"total\":68319354880,\"used\":58731814912,\"free\":6070251520,\"usage_percent\":90.6326266209893},{\"device\":\"/dev/nvme0n1p9\",\"mountpoint\":\"/boot\",\"fstype\":\"ext4\",\"total\":989052928,\"used\":110411776,\"free\":810643456,\"usage_percent\":11.987530406862723},{\"device\":\"/dev/nvme0n1p1\",\"mountpoint\":\"/boot/efi\",\"fstype\":\"vfat\",\"total\":268435456,\"used\":34963456,\"free\":233472000,\"usage_percent\":13.02490234375}],\"cpu\":{\"manufacturer\":\"GenuineIntel\",\"cpu_speed_mhz\":4400,\"cores\":4,\"model\":\"11th Gen Intel(R) Core(TM) i5-11300H @ 3.10GHz\",\"sockets\":1,\"cores_per_socket\":4,\"logical_processors\":8,\"hyperthread\":true,\"usage_per_core\":[11.340206185613408,24.489795918261283,9.183673470022242,12.244897959503758,13.26530612288081,23.46938775535205,6.25,10.101010101223068],\"overall_usage\":6.979695431366388}}}"';

        $messages = (json_decode(json_decode($jsonData, true), true));

        (new MagnesiaHandler($messages))->handlePayload();

        dd("stopper");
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
                (new MagnesiaHandler($message))->handlePayload();
            }
        };
    }

}
