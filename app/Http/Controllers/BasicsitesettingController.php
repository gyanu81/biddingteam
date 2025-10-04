<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Basicsitesetting;
use Illuminate\Support\Facades\Storage;

class BasicsitesettingController extends Controller
{
    public function index()
    {
        $basicsitesetting = Basicsitesetting::latest()->get();
        return view('basicsitesetting.index', compact('basicsitesetting'));
    }

    public function store(Request $request)
    {
      //  dd($request);
        // Validate the incoming data
        $validatedData = $request->validate([
            'logo'          => 'required',
            'website_name'  => 'required|string|max:255',
            'contact_no'    => 'required|string|max:20',
            'email'         => 'required|email|max:255',
            'about_us'      => 'required|string',
            'status'        => 'required|string|in:Active,Deactive',
        ]);

        // Store the Logo file if provided
       if ($request->hasFile('logo')) {
    $originalName = $request->file('logo')->getClientOriginalName(); // keep original name
    $logoPath = $request->file('logo')->storeAs('logos', $originalName, 'public');
}
        // Create a new record
        Basicsitesetting::create([
            'logo'         => $logoPath,
            'website_name' => $request->website_name,
            'contact_no'   => $request->contact_no,
            'email'        => $request->email,
            'about_us'     => $request->about_us,
            'status'       => $request->status,
        ]);

        return redirect()->route('basicsitesettinges.index')->with('success', 'Site setting added successfully.');
    }

    public function edit($id)
    {
        $basicsitesetting = Basicsitesetting::findOrFail($id);
        return response()->json($basicsitesetting);
    }

    public function update(Request $request, $id)
    {
  $basicsitesetting = Basicsitesetting::where('id',$request->id)->first();


        // Validate the incoming data
        $validatedData = $request->validate([
            'logo'          => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'website_name'  => 'required|string|max:255',
            'contact_no'    => 'required|string|max:20',
            'email'         => 'required|email|max:255',
            'about_us'      => 'required|string',
            'status'        => 'required|string|in:Active,Deactive',
        ]);

     if ($request->hasFile('logo')) {
    if ($basicsitesetting->logo) {
        Storage::disk('public')->delete($basicsitesetting->logo);
    }

    $originalName = $request->file('logo')->getClientOriginalName();
    $logoPath = $request->file('logo')->storeAs('logos', $originalName, 'public');
    $basicsitesetting->logo = $logoPath;
}
        // Update other fields
        $basicsitesetting->website_name = $request->website_name;
        $basicsitesetting->contact_no   = $request->contact_no;
        $basicsitesetting->email        = $request->email;
        $basicsitesetting->about_us     = $request->about_us;
        $basicsitesetting->status       = $request->status;

        $basicsitesetting->save();

        return redirect()->route('basicsitesettinges.index')->with('success', 'Site setting updated successfully.');
    }

    public function destroy($id)
    {
        $record = Basicsitesetting::findOrFail($id);

        // Delete the associated Logo file if it exists
        if ($record->logo) {
            Storage::disk('public')->delete($record->logo);
        }

        // Delete the record
        $record->delete();

        return redirect()->route('basicsitesettinges.index')->with('success', 'Site setting deleted successfully.');
    }
}
