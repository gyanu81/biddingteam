<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tender;
use App\Models\Alldistrict;
use App\Models\Department;
use Illuminate\Support\Facades\Storage;

class TenderController extends Controller
{
    public function index()
    {
        $tender = Tender::latest()->get();
$State_Name = Alldistrict::select('State_Name')->distinct()->get();
      
        $department = Department::latest()->get();
        return view('tender.index', compact('tender','department','State_Name'));
    }

    public function store(Request $request)
    {
               // ✅ Validation rules
    $request->validate([
        'tender_title'     => 'required|string|max:255',
        'reference_no'     => 'required|string|max:255',
        'scope'            => 'nullable|string|max:255',
        'department'       => 'nullable|string|max:255',
        'state'            => 'nullable|string|max:255',
        'district'         => 'nullable|string|max:255',
        'start_date'       => 'nullable|date',
        'tender_end_date'  => 'nullable|date',
        'tender_fee'       => 'nullable|numeric',
        'emd'              => 'nullable|numeric',
        'pbg'              => 'nullable|numeric',
        'view_price'            => 'nullable|numeric',
        'pdf'              => 'nullable|mimes:pdf',
        'image'            => 'nullable|image|mimes:jpg,jpeg,png',
        'important_url'    => 'nullable',
        'remark'           => 'nullable',
    ]);
        // save one by one (your style)
        $tender = new Tender();
        $tender->tender_title   = $request->tender_title;
        $tender->reference_no   = $request->reference_no;
        $tender->scope          = $request->scope;
        $tender->department     = $request->department;
        $tender->state          = $request->state;
        $tender->district       = $request->district;
        $tender->start_date     = $request->start_date;
        $tender->tender_end_date= $request->tender_end_date;
        $tender->tender_fee     = $request->tender_fee;
        $tender->emd            = $request->emd;
        $tender->pbg            = $request->pbg;
        $tender->view_price          = $request->view_price;

        // 📂 Save PDF
        if ($request->hasFile('pdf')) {
            $pdfName = time().'_'.$request->file('pdf')->getClientOriginalName();
            $tender->pdf = $request->file('pdf')->storeAs('pdfs', $pdfName, 'public');
        }

        // 📂 Save Image
        if ($request->hasFile('image')) {
            $imgName = time().'_'.$request->file('image')->getClientOriginalName();
            $tender->image = $request->file('image')->storeAs('images', $imgName, 'public');
        }

        $tender->important_url  = $request->important_url;
        $tender->remark         = $request->remark;
        $tender->save();

        return redirect()->route('tenderes.index')->with('success', 'Tender added successfully.');
    }

    public function edit($id)
    {
        $tender = Tender::findOrFail($id);
        return response()->json($tender);
    }

    public function update(Request $request, $id)
    {

          // ✅ Validation rules
    $request->validate([
        'tender_title'     => 'required|string|max:255',
        'reference_no'     => 'required|string|max:255',
        'scope'            => 'nullable|string|max:255',
        'department'       => 'nullable|string|max:255',
        'state'            => 'nullable|string|max:255',
        'district'         => 'nullable|string|max:255',
        'start_date'       => 'nullable|date',
        'tender_end_date'  => 'nullable|date',
        'tender_fee'       => 'nullable|numeric',
        'emd'              => 'nullable|numeric',
        'pbg'              => 'nullable|numeric',
        'view_price'            => 'nullable|numeric',
        'pdf'              => 'nullable|mimes:pdf',
        'image'            => 'nullable|image|mimes:jpg,jpeg,png',
        'important_url'    => 'nullable',
        'remark'           => 'nullable',
    ]);
        $tender = Tender::where('id',$request->id)->first();

        $tender->tender_title   = $request->tender_title;
        $tender->reference_no   = $request->reference_no;
        $tender->scope          = $request->scope;
        $tender->department     = $request->department;
        $tender->state          = $request->state;
        $tender->district       = $request->district;
        $tender->start_date     = $request->start_date;
        $tender->tender_end_date= $request->tender_end_date;
        $tender->tender_fee     = $request->tender_fee;
        $tender->emd            = $request->emd;
        $tender->pbg            = $request->pbg;
        $tender->view_price          = $request->view_price;

        // 📂 Update PDF
        if ($request->hasFile('pdf')) {
            if ($tender->pdf) {
                Storage::disk('public')->delete($tender->pdf);
            }
            $pdfName = time().'_'.$request->file('pdf')->getClientOriginalName();
            $tender->pdf = $request->file('pdf')->storeAs('pdfs', $pdfName, 'public');
        }

        // 📂 Update Image
        if ($request->hasFile('image')) {
            if ($tender->image) {
                Storage::disk('public')->delete($tender->image);
            }
            $imgName = time().'_'.$request->file('image')->getClientOriginalName();
            $tender->image = $request->file('image')->storeAs('images', $imgName, 'public');
        }

        $tender->important_url  = $request->important_url;
        $tender->remark         = $request->remark;
        $tender->save();

        return redirect()->route('tenderes.index')->with('success', 'Tender updated successfully.');
    }

    public function destroy($id)
    {
        $tender = Tender::findOrFail($id);

        if ($tender->pdf) {
            Storage::disk('public')->delete($tender->pdf);
        }
        if ($tender->image) {
            Storage::disk('public')->delete($tender->image);
        }

        $tender->delete();

        return redirect()->route('tenderes.index')->with('success', 'Tender deleted successfully.');
    }
}
