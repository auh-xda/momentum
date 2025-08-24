<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EndpointInterface extends Model
{
    protected $table = 'endpoint_interfaces';

    protected $guarded = [];

    public function ips()
    {
        return $this->hasMany(EndpointInterfaceIp::class, 'interface_id');
    }
}
