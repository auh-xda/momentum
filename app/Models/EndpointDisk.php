<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EndpointDisk extends Model
{
    protected $table = 'endpoint_disks';

    protected $guarded = [];

    public function usage(): HasMany
    {
        return $this->hasMany(EndpointDiskUsage::class, 'disk_id', 'id');
    }

    public function currentUsage(): HasOne
    {
        return $this->hasOne(EndpointDiskUsage::class, 'disk_id', 'id')
            ->orderBy('id', 'desc');
    }
}
