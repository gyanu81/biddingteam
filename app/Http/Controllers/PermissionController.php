<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('XSS');
    }
    public function index()
    {
        if (Auth::user()->can('permission')) {
        $permissions = Permission::all();
        $roles = Role::get();
        return view('permission.index')->with('permissions', $permissions)->with('roles', $roles);
        } else {
            if(Session::get('error')=='Permission denied.'){Session::forget('error');return redirect()->route('dashboard')->with('error', __('Permission denied.'));}
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    public function create()
    {
        if (Auth::user()->can('permission')) {
        $roles = Role::get();
        return view('permission.create')->with('roles', $roles);
        } else {
            if(Session::get('error')=='Permission denied.'){Session::forget('error');return redirect()->route('dashboard')->with('error', __('Permission denied.'));}
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    public function store(Request $request)
    {
        if (Auth::user()->can('permission')) {
        $this->validate(
            $request, [
                'name' => 'required|max:80',
                'key' => 'required|unique:permissions',
            ]
        );

        $name             = $request['name'];
        $key             = $request['key'];
        $permission       = new Permission;
        $permission->name = $name;
        $permission->key = $key;
        $roles = $request['roles'];
        $permission->save();
        if(!empty($request['roles']))
        {
            foreach($roles as $role)
            {
                $r          = Role::where('id', '=', $role)->firstOrFail();
                $permission = Permission::where('key', '=', $key)->first();
                $r->givePermissionTo($permission);
            }
        }

        return redirect()->route('permission.index')->with(
            'success', 'Permission ' . $permission->name . ' added!'
        );
        } else {
            if(Session::get('error')=='Permission denied.'){Session::forget('error');return redirect()->route('dashboard')->with('error', __('Permission denied.'));}
            return redirect()->back()->with('error', __('Permission denied.'));
        }

    }


    public function edit(Permission $permission)
    {
        if (Auth::user()->can('permission')) {
            $roles = Role::where('created_by', '=', \Auth::user()->creatorId())->get();

        return view('permission.edit', compact('roles', 'permission'));
            } else {
        if(Session::get('error')=='Permission denied.'){Session::forget('error');return redirect()->route('dashboard')->with('error', __('Permission denied.'));}
        return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function update(Request $request, Permission $permission)
    {
        if (Auth::user()->can('permission')) {

        $permission = Permission::findOrFail($permission['id']);
        $this->validate(
            $request, [
                'name' => 'required|max:40',
            ]
        );
        $input = $request->all();
        $permission->fill($input)->save();

        return redirect()->route('permissions.index')->with(
            'success', 'Permission ' . $permission->name . ' updated!'
        );
        } else {
            if(Session::get('error')=='Permission denied.'){Session::forget('error');return redirect()->route('dashboard')->with('error', __('Permission denied.'));}
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function destroy($id)
    {
        if (Auth::user()->can('permission')) {

        $permission = Permission::findOrFail($id);
        $permission->delete();

        return redirect()->route('permission.index')->with(
            'success', 'Permission deleted!'
        );
            } else {
        if(Session::get('error')=='Permission denied.'){Session::forget('error');return redirect()->route('dashboard')->with('error', __('Permission denied.'));}
        return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
