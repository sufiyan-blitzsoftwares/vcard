<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
        // If your roles primary key is `role_id`, tell Eloquent about it:
    protected $primaryKey = 'role_id';

    // If your roles table doesn't use timestamps, optionally disable them:
    // public $timestamps = false;
    public function users()
    {
        return $this->hasMany('App\User');
    }
}
