<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;
use Illuminate\Support\Facades\Storage;

class VendorController extends Controller
{
    public function index()
    {
        $vendor = Vendor::latest()->get();
        return view('vendor.index', compact('vendor'));
    }

    public function store(Request $request)
    {
        // Validate the incoming data
        $validatedData = $request->validate([
            'name' => 'required',
            'description' => 'nullable|string',
             'status' => 'nullable|string',
            'pdf' => 'required', // Ensures the file is a PDF with max size 2MB
        ]);

      


        
        // Store the PDF file if provided
        $filePath = null;
        if ($request->hasFile('pdf')) {
            $originalName = $request->file('pdf')->getClientOriginalName();
            $filePath = $request->file('pdf')->storeAs('pdfs', $originalName, 'public');
        }


        // Create a new record
        Vendor::create([
            'name' => $request->name,
            'description' => $request->description,
             'status' => $request->status,
            'pdf' => $filePath,
        ]);

        return redirect()->route('vendors.index')->with('success', 'vendor added successfully.');
    }

    public function edit($id)
    {
        $vendor = Vendor::findOrFail($id);
        return response()->json($vendor);
    }

    public function update(Request $request, $id)
    {
        $vendor = Vendor::where('id',$request->id)->first();

        // Validate the incoming data
        $validatedData = $request->validate([
            'name' => 'required',
            'description' => 'nullable|string',
              'status' => 'nullable|string',
            'pdf' => 'nullable', // Allows optional PDF upload
        ]);

          // Update the PDF file if provided
        if ($request->hasFile('pdf')) {
            // Delete the old file if it exists
            if ($vendor->pdf) {
                Storage::disk('public')->delete($vendor->pdf);
            }

            // Store the new file with original name
            $originalName = $request->file('pdf')->getClientOriginalName();
            $filePath = $request->file('pdf')->storeAs('pdfs', $originalName, 'public');
            $vendor->pdf = $filePath;
        }

        // Update other fields
        $vendor->name = $request->name;
        $vendor->description = $request->description;
         $vendor->status = $request->status;
        $vendor->save();

        return redirect()->route('vendors.index')->with('success', 'vendor updated successfully.');
    }

    public function destroy($id)
    {
        $record = Vendor::findOrFail($id);

        // Delete the associated PDF file if it exists
        if ($record->pdf) {
            Storage::disk('public')->delete($record->pdf);
        }

        // Delete the record
        $record->delete();

        return redirect()->route('vendors.index')->with('success', 'vendor deleted successfully.');
    }
}
