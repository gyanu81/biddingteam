<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slider;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    public function index()
    {
        $slider = Slider::latest()->get();
        return view('slider.index', compact('slider'));
    }

    public function store(Request $request)
    {
        // Validate the incoming data
        $validatedData = $request->validate([
            'name' => 'required',
            
             'status' => 'nullable|string',
            'image' => 'required', // Ensures the file is a image with max size 2MB
        ]);

      


        
        // Store the image file if provided
        $filePath = null;
        if ($request->hasFile('image')) {
            $originalName = $request->file('image')->getClientOriginalName();
            $filePath = $request->file('image')->storeAs('images', $originalName, 'public');
        }


        // Create a new record
        Slider::create([
            'name' => $request->name,

             'status' => $request->status,
            'image' => $filePath,
        ]);

        return redirect()->route('sliders.index')->with('success', 'slider added successfully.');
    }

    public function edit($id)
    {
        $slider = Slider::findOrFail($id);
        return response()->json($slider);
    }

    public function update(Request $request, $id)
    {
        $slider = Slider::where('id',$request->id)->first();

        // Validate the incoming data
        $validatedData = $request->validate([
            'name' => 'required',
 
              'status' => 'nullable|string',
            'image' => 'nullable', // Allows optional image upload
        ]);

          // Update the image file if provided
        if ($request->hasFile('image')) {
            // Delete the old file if it exists
            if ($slider->image) {
                Storage::disk('public')->delete($slider->image);
            }

            // Store the new file with original name
            $originalName = $request->file('image')->getClientOriginalName();
            $filePath = $request->file('image')->storeAs('images', $originalName, 'public');
            $slider->image = $filePath;
        }

        // Update other fields
        $slider->name = $request->name;

         $slider->status = $request->status;
        $slider->save();

        return redirect()->route('sliders.index')->with('success', 'slider updated successfully.');
    }

    public function destroy($id)
    {
        $record = Slider::findOrFail($id);

        // Delete the associated image file if it exists
        if ($record->image) {
            Storage::disk('public')->delete($record->image);
        }

        // Delete the record
        $record->delete();

        return redirect()->route('sliders.index')->with('success', 'slider deleted successfully.');
    }
}
