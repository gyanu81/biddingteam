<?php

namespace App\Http\Controllers;

use App\Helper\LogActivity;
use App\Models\IDcardType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IdtypeController extends Controller
{
    public function __construct(){
        $this->middleware('auth');
    }
    public function index()
    {
        if(Auth::user()->can('view_id_type')) {
            $idcardtypes = IDcardType::get();
            LogActivity::addToLog('ID Card List Viewed', 'View');
            return view('Idcardtype.index', compact('idcardtypes'));
        }else{
            return redirect()->back()->with('error', 'Permission denied.');
        }
    }
    public function store(Request $request)
    {
        if(Auth::user()->can('edit_id_type')) {
            IDcardType::create(['name'=>$request->name,'created_by'=>Auth::user()->id]);
            LogActivity::addToLog('ID Card Type: '.$request->name.', added', 'Create');
            return back()->with('success','ID Card Type added successfully');
        }else{
            return redirect()->back()->with('error', 'Permission denied.');
        }
    }
    public function update(Request $request)
    {
        if(Auth::user()->can('edit_id_type')) {
            $idtype = IDcardType::where('id',$request->idtype)->first();
            $idtype->name=$request->name;
            $idtype->save();
            LogActivity::addToLog('ID Card Type updated', 'Update');
            return back()->with('success','ID Card Type updated successfully');
        }else{
            return redirect()->back()->with('error', 'Permission denied.');
        }
    }
    public function destroy($id)
    {
        if(Auth::user()->can('delete_visitor')) {
            $delete = IDcardType::where('id',$id)->first();
            LogActivity::addToLog('ID Card Type: ' . $delete->name . ', deleted', 'Delete');
            $delete->delete();
            return back()->with('success', 'Successfully Deleted!');
        }else{
            return redirect()->back()->with('error', 'Permission denied.');
        }
    }
}
