<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EndpointCpu extends Model
{
    protected $table = 'endpoint_cpus';

    protected $guarded = [];

    public function usage()
    {
        return $this->hasMany(EndpointCpuUsage::class, 'cpu_id');
    }
}
