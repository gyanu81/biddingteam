<?php

namespace App\Http\Controllers;

use App\Helper\LogActivity;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('XSS');
    }
    public function index()
    {
        if(\Auth::user()->can('view_role'))
        {
            LogActivity::addToLog('Role Viewed','View');
            $roles = Role::get();
            $user = Auth::user();
            //if($user->type == 'super admin' || $user->type == 'company')
            if($user->type != 'super admin' || $user->type != 'admin')
            {
                $permissions = Permission::all()->pluck('name', 'id')->toArray();
            }
            else
            {
                $permissions = new Collection();
                foreach($user->roles as $role)
                {
                    $permissions = $permissions->merge($role->permissions);
                }
                $permissions = $permissions->pluck('name', 'id')->toArray();

            }
                return view('role.index', ['permissions' => $permissions])->with('roles', $roles);
            }
            else
            {
                return redirect()->back()->with('error', 'Permission denied.');
            }
    }
    public function store(Request $request)
    {
       // dd($request->all());
        if(Auth::user()->can('create_role'))
        {
            $this->validate(
                $request, [
                    'name' => 'required|max:100|unique:roles,name,NULL,id',
                    'permissions' => 'required',
                ]
            );
            $name             = $request['name'];
            $role             = new Role();
            $role->name       = $name;
                 $name_clean = str_replace(" ", "_", $name);
                 $name_clean = strtolower($name_clean);
            $role->slug       = $name_clean;
            $role->created_by = Auth::id();
        $role->save();
        $permissions      = $request['permissions'];
            foreach($permissions as $permission)
            {
                $p    = Permission::where('id', '=', $permission)->firstOrFail();
                $role = Role::where('name', '=', $name)->first();
                $role->givePermissionTo($p);
            }
            LogActivity::addToLog($name.' Role Added','Create');
            return redirect()->route('roles.index')->with('success', 'Role successfully created.');
        }
        else
        {
            return redirect()->back()->with('error', 'Permission denied.');
        }
    }
    public function edit($id)
    {
        if(Auth::user()->can('edit_role'))
        {
            $user = Auth::user();
            if($user->type == 'super admin' || $user->type == 'company')
            {
                $permissions = Permission::all()->pluck('name', 'key')->toArray();
            }
            else
            {
                $permissions = new Collection();
                foreach($user->roles as $role1)
                {
                    $permissions = $permissions->merge($role1->permissions);
                }
                $permissions = $permissions->pluck('name', 'key')->toArray();
            }
            $role=Role::where('id',$id)->first();
            return view('role.edit', compact('role', 'permissions'));
        }
        else
        {
           return redirect()->back()->with('error', 'Permission denied.');
        }
    }
    public function update(Request $request, $id)
    {
        if(Auth::user()->can('update-role'))
        {
            LogActivity::addToLog('Role Updated','Update');
            $role=Role::where('id',$id)->first();
                $this->validate(
                    $request, [
                        'name' => 'required|max:100',
                        'permissions' => 'required',
                    ]
                );
            $input       = $request->except(['permissions']);
            $permissions = $request['permissions'];
            $role->fill($input)->save();
            $p_all = Permission::all();
            //foreach($p_all as $p)
            //{
                $role->revokePermissionTo();
            //}
            foreach($permissions as $permission)
            {
                $p = Permission::where('key', '=', $permission)->firstOrFail();
                $role->givePermissionTo($p);
            }
            LogActivity::addToLog($role->name.' Role Updated','Edit');
            return redirect()->route('roles.index')->with('success', 'Role successfully updated.');
        }
        else
        {
            return redirect()->back()->with('error', 'Permission denied.');
        }
    }
    public function destroy(Request $request,$id)
    {
        if(Auth::user()->can('delete-role'))
        {
            $role=Role::where('id',$id)->first();
            $role->delete();
            return redirect()->route('roles.index')->with(
                'success', 'Role successfully deleted.'
            );
            LogActivity::addToLog($role->name.' Role Deleted','Delete');
        }
        else
        {
            return redirect()->back()->with('error', 'Permission denied.');
        }
    }
}
