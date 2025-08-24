<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $table = 'organizations';

    protected $guarded = [];

    public function clients()
    {
        return $this->hasMany(OrgClients::class, 'organization_id', 'id');
    }
}
