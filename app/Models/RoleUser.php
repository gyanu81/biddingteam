<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleUser extends Model
{
    protected $guarded=[];
    public function roleName()
    {
        return $this->belongsTo('App\Role','role_id','id');
    }
}
