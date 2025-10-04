<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    protected $guarded=[];
    protected $casts = [
        'permissions' => 'array',
    ];
    public function users()
    {
        return $this->belongsToMany(User::class, 'role_users');
    }

    public function hasAccess(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission))
                return true;
        }
        return false;
    }

    private function hasPermission(string $permission): bool
    {
        return $this->permissions[$permission] ?? false;
    }
    public function setPermissionAttribute($value)
    {
        $properties = [];

        foreach ($value as $array_item) {
            if (!is_null($array_item['key'])) {
                $properties[] = $array_item;
            }
        }

        $this->attributes['permissions'] = json_encode($properties);
    }
    public function givePermissionTo($permission)
    {
        $keyName = $this->permissions;//json_decode($this->permissions, true);
        $keyName["$permission->key"] = true;
        //dd($keyName);
        $this->permissions = $keyName;//json_encode($keyName);
        $this->save();
    }
    public function revokePermissionTo()
    {
        $this->permissions = [];//json_encode();
        $this->save();
    }
}
