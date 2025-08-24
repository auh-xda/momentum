<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EndpointPower extends Model
{
    protected $table = 'endpoint_powers';

    protected $guarded = [];

    public function status()
    {
        return $this->hasMany(EndpointPowerStatus::class, 'power_id', 'id');
    }

    public function statusCurrent()
    {
        return $this->hasOne(EndpointPowerStatus::class, 'power_id', 'id')->orderBy('id', 'desc');
    }
}
