<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrgClients extends Model
{
    protected $table = 'organization_clients';

    protected $guarded = [];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
