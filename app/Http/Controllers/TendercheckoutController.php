<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tendercheckout;
use Illuminate\Support\Facades\Storage;

class TendercheckoutController extends Controller
{
    public function index()
    {
        $tendercheckout = Tendercheckout::latest()->get();
        return view('tendercheckout.index', compact('tendercheckout'));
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
        Tendercheckout::create([
            'name' => $request->name,
            'description' => $request->description,
             'status' => $request->status,
            'pdf' => $filePath,
        ]);

        return redirect()->route('tendercheckouts.index')->with('success', 'tendercheckout added successfully.');
    }

    public function edit($id)
    {
        $tendercheckout = Tendercheckout::findOrFail($id);
        return response()->json($tendercheckout);
    }

    public function update(Request $request, $id)
    {
        $tendercheckout = Tendercheckout::where('id',$request->id)->first();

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
            if ($tendercheckout->pdf) {
                Storage::disk('public')->delete($tendercheckout->pdf);
            }

            // Store the new file with original name
            $originalName = $request->file('pdf')->getClientOriginalName();
            $filePath = $request->file('pdf')->storeAs('pdfs', $originalName, 'public');
            $tendercheckout->pdf = $filePath;
        }

        // Update other fields
        $tendercheckout->name = $request->name;
        $tendercheckout->description = $request->description;
         $tendercheckout->status = $request->status;
        $tendercheckout->save();

        return redirect()->route('tendercheckouts.index')->with('success', 'tendercheckout updated successfully.');
    }

    public function destroy($id)
    {
        $record = Tendercheckout::findOrFail($id);

        // Delete the associated PDF file if it exists
        if ($record->pdf) {
            Storage::disk('public')->delete($record->pdf);
        }

        // Delete the record
        $record->delete();

        return redirect()->route('tendercheckouts.index')->with('success', 'tendercheckout deleted successfully.');
    }
}
