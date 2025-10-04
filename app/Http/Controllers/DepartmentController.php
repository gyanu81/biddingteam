<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use Illuminate\Support\Facades\Storage;

class DepartmentController extends Controller
{
    public function index()
    {
        $department = Department::latest()->get();
        return view('department.index', compact('department'));
    }

    public function store(Request $request)
    {
        // Validate the incoming data
        $validatedData = $request->validate([
            'name' => 'required',
        
             'status' => 'nullable|string',
       
        ]);

      


        
       

        // Create a new record
        Department::create([
            'name' => $request->name,
            
             'status' => $request->status,
         
        ]);

        return redirect()->route('departmentes.index')->with('success', 'department added successfully.');
    }

    public function edit($id)
    {
        $department = Department::findOrFail($id);
        return response()->json($department);
    }

    public function update(Request $request, $id)
    {
        $department = Department::where('id',$request->id)->first();

        // Validate the incoming data
        $validatedData = $request->validate([
            'name' => 'required',
           
              'status' => 'nullable|string',
           
        ]);

          // Update the PDF file if provided
     

        // Update other fields
        $department->name = $request->name;
 
         $department->status = $request->status;
        $department->save();

        return redirect()->route('departmentes.index')->with('success', 'department updated successfully.');
    }

    public function destroy($id)
    {
        $record = Department::findOrFail($id);

       
        // Delete the record
        $record->delete();

        return redirect()->route('departmentes.index')->with('success', 'department deleted successfully.');
    }
}
