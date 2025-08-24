<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Endpoint extends Model
{
    protected $table = 'endpoints';

    protected $guarded = [];

    public function power()
    {
        return $this->hasMany(EndpointPower::class, 'endpoint_id');
    }

    public function powerCurrent()
    {
        return $this->hasOne(EndpointPower::class, 'endpoint_id')
            ->orderBy('id', 'desc');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function cpu()
    {
        return $this->hasMany(EndpointCpu::class, 'endpoint_id');
    }

    public function cpuCurrent()
    {
        return $this->hasOne(EndpointCpu::class, 'endpoint_id')
            ->orderBy('id', 'desc');
    }

    public function memory()
    {
        return $this->hasOne(EndpointMemory::class, 'endpoint_id');
    }

    public function disk()
    {
        return $this->hasMany(EndpointDisk::class, 'endpoint_id');
    }

    public function interface()
    {
        return $this->hasMany(EndpointInterface::class, 'endpoint_id');
    }
}
