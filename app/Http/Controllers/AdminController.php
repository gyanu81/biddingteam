<?php

namespace App\Http\Controllers;

use App\Helper\LogActivity;
use League\Csv\Reader;

use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\Profile;
use App\Models\Department;


use App\Models\Alldistrict;

use App\Models\Address;

use App\Models\User;
use App\Models\Role;

use Illuminate\Support\Facades\Auth;
use DB;
use Illuminate\Support\Str;
use Illuminate\Testing\Fluent\Concerns\Has;
use Illuminate\Validation\Rules\Unique;
use Instamojo\Exceptions\InstamojoException;
use Instamojo\Instamojo;
use PHPUnit\TextUI\XmlConfiguration\Groups;
use Symfony\Contracts\Service\Attribute\Required;
use function GuzzleHttp\Promise\all;
use DateTime;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

use App\Models\state;
use App\Models\contactus;
use App\Models\about;
use App\Models\slider;
use App\Models\logo;



class AdminController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth')->except('add_member_post', 'getBlock', 'getPanchayat', 'getVillage');
    }
    public function dashboard(Request $request)
{
    $users = []; // default, so it's always defined

    if (Auth::user()->type == "super admin") {
        $users = User::latest()->get();
    } elseif (Auth::user()->type == "admin") {
        $users = User::whereNotIn('id', [Auth::user()->id])->latest()->get();
    } elseif (Auth::user()->type == "vendor") {
        // example: vendors don’t need all users, maybe show only their own record
        $users = User::where('id', Auth::id())->get();
    }

    return view('Dashboard.dashboard', compact('users'));
}

   


       






   














    




   

    public function index()
    {
        return view('admin.login');
    }

    public function auths(Request $request)
    {
        $email = $request->post('email');
        $password = $request->post('password');
        $result = User::where(['email' => $email, 'password' => $password])->get();
        echo '<pre>';
        print_r($result);
    }

   












    /*profile*/
    public function profile()
    {
        $profiles = Profile::latest()->get();
        $user = Auth::user();

        return view('Profile.profile', compact('profiles', 'user'));
    }



    public function users()
    {
        if (Auth::user()->type == "super admin") {
            $users = User::latest()->get();
        }
        if (Auth::user()->type == "admin") {
            $users = User::whereNotIn('id', [Auth::user()->id])->latest()->get();
        }
        LogActivity::addToLog('Users Viewed', 'View');
        return view('Users.users', compact('users'));
    }
    public function add_users()
    {
        $data['State_Name'] = Alldistrict::select('State_Name')->distinct()->get();
        $roles = Role::whereNotIn('slug', ['super_admin'])->get();
        $department = Department::latest()->get();
        return view('Users.add_users', compact('roles','department'), $data);
    }
    public function add_users_post(Request $request)
    {
        Log::info('User Add Process Started', ['request' => $request->all()]);
    
        // Validate incoming request
        $this->validate($request, [
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:10',
            'username' => 'nullable|string|max:50|unique:users,username',
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@#$&])[A-Za-z\d@#$&]{8,}$/'
            ],
            'role' => 'required|exists:roles,id',
            'state' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'status' => 'nullable|in:Active,Inactive',
            'address' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        Log::info('Validation Passed');
    
        DB::beginTransaction(); // Start the transaction
        try {
            Log::info('Transaction Started');
    
            // Create user object
            $user = new User();
            $user->fname = $request->fname;
            $user->lname = $request->lname;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->username = $request->username;
            $user->state = $request->state;
            $user->district = $request->district;
            $user->status = $request->status ?? 'active'; // default status if not provided
            $user->address = $request->address;
            $user->department = $request->department;
    
            Log::info('User basic info assigned', [
                'fname' => $user->fname,
                'lname' => $user->lname,
                'email' => $user->email
            ]);
    
            // Optional: Generate a user hash
            $userHash = bin2hex(random_bytes(5)); // 10 character random hash
            $user->user_hash = $userHash;
            Log::info('User hash generated', ['user_hash' => $userHash]);
    
            // Hash password with user_hash (optional)
            $hashedPassword = Hash::make($request->password . $userHash);
            $user->password = $hashedPassword;
            Log::info('Password hashed');
    
            // Handle image upload if exists
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('upload/product/'), $filename);
                $user->image = $filename;
                Log::info('Image uploaded', ['image' => $filename]);
            }
    
            // Get role and set role info
            $role = Role::where('id', $request->role)->first();
            Log::info('Role fetched', ['role_id' => $role->id, 'role_name' => $role->name]);
    
            $user->role = $role->id;
            $user->type = $role->slug;
    
            $user->save();
            Log::info('User saved to database', ['user_id' => $user->id]);
    
            // Generate and update User_ID (prefix + user ID)
            $prefix = strtoupper($user->type);
            $user->User_ID = $prefix . str_pad($user->id, 4, '0', STR_PAD_LEFT);
            $user->save();
            Log::info('User_ID generated and updated', ['User_ID' => $user->User_ID]);
    
            // Assign role (if you are using Spatie permissions)
            $user->assignRole($role);
            Log::info('Role assigned using Spatie', ['assigned_role' => $role->name]);
    
            // Log activity
            LogActivity::addToLog('New User ' . $user->fname . ' ' . $user->lname . ' Added', 'View');
            Log::info('Activity logged');
    
            DB::commit(); // Commit transaction
            Log::info('Transaction committed successfully');
    
            return redirect()->route('users')->with('success', 'Successfully Added');
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback transaction on error
            Log::error('Transaction rolled back due to error', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    
    
        public function edit_users($id)
        {
            $data['State_Name'] = Alldistrict::select('State_Name')->distinct()->get();
            $users = User::where('id', $id)->first();
            $department = Department::latest()->get();
            $roles = Role::whereNotIn('slug', ['super_admin'])->get();
            return view('Users.edit_users', compact('users', 'id', 'roles','department'), $data);
        }
        public function edit_users_post(Request $request)
{
    Log::info('User Edit Process Started', ['request' => $request->all()]);

    // Validate incoming request
    $this->validate($request, [
        'id' => 'required|exists:users,id',
        'fname' => 'required|string|max:255',
        'lname' => 'required|string|max:255',
        'department' => 'nullable|string|max:255',
        'email' => 'required|email|unique:users,email,'.$request->id,
        'phone' => 'required|string|max:10',
        'username' => 'nullable|string|max:50|unique:users,username,'.$request->id,
        'password' => [
            'nullable',
            'string',
            'min:8',
            'regex:/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@#$&])[A-Za-z\d@#$&]{8,}$/'
        ],
        'role' => 'required|exists:roles,id',
        'state' => 'nullable|string|max:100',
        'district' => 'nullable|string|max:100',
        'status' => 'nullable|in:Active,Inactive',
        'address' => 'nullable|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    Log::info('Validation Passed');

    DB::beginTransaction(); // Start the transaction
    try {
        Log::info('Transaction Started');

        // Find the user to edit
        $user = User::findOrFail($request->id);
        Log::info('User found', ['user_id' => $user->id]);

        // Update user details
        $user->fname = $request->fname;
        $user->lname = $request->lname;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->username = $request->username;
        $user->state = $request->state;
        $user->district = $request->district;
        $user->status = $request->status ?? $user->status; // Keep existing if not provided
        $user->address = $request->address;
        $user->department = $request->department;

        Log::info('User basic info updated', [
            'fname' => $user->fname,
            'lname' => $user->lname,
            'email' => $user->email
        ]);
    // Optional: Generate a user hash
    $userHash = bin2hex(random_bytes(5)); // 10 character random hash
    $user->user_hash = $userHash;
    Log::info('User hash generated', ['user_hash' => $userHash]);

        // Update password if provided
        if ($request->filled('password')) {
            $hashedPassword = Hash::make($request->password . $user->user_hash);
            $user->password = $hashedPassword;
            Log::info('Password updated');
        }

        // Handle image upload if exists
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($user->image && file_exists(public_path('upload/product/'.$user->image))) {
                unlink(public_path('upload/product/'.$user->image));
            }

            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('upload/product/'), $filename);
            $user->image = $filename;
            Log::info('Image uploaded', ['image' => $filename]);
        }

        // Get role and update role info
        $role = Role::findOrFail($request->role);
        Log::info('Role fetched', ['role_id' => $role->id, 'role_name' => $role->name]);

        // Update role information
        $user->roles()->detach(); // Remove existing roles
        $user->role = $role->id;
        $user->type = $role->slug;
        $user->assignRole($role); // Assign new role
        Log::info('Role updated', ['new_role' => $role->name]);
       
        $user->save();
        Log::info('User updated in database', ['user_id' => $user->id]);

        // Log activity
        LogActivity::addToLog('User ' . $user->fname . ' ' . $user->lname . ' Updated', 'View');
        Log::info('Activity logged');

        DB::commit(); // Commit transaction
        Log::info('Transaction committed successfully');

        return redirect()->route('users')->with('success', 'Successfully Updated');
    } catch (\Exception $e) {
        DB::rollBack(); // Rollback transaction on error
        Log::error('Transaction rolled back due to error', ['error' => $e->getMessage()]);
        return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
    }
}
    public function delete_users($id)
    {
        //dd($id);
        $delete = User::where('id',$id)->first();
        LogActivity::addToLog('User ' . $delete->fname . ' ' . $delete->lname . ' Deleted', 'View');
        $delete->delete();
        return back()->with('success', 'Successfully Deleted!');
    }
    public function view_users($id)
    {
        $users = User::where('id', $id)->first();
        return view('Users.view_users', compact('users', 'id'));
    }
    /*role*/
    public function role()
    {
        $roles = Role::latest()->get();
        return view('Role.role', compact('roles'));
    }
    public function add_role()
    {
        return view('Role.add_role');
    }
    public function add_role_post(Request $request)
    {
        $add_role = new Role;
        $add_role->name = $request->name;
        $add_role->save();
        return redirect()->route('role')->with('success', 'Successfully Added');
    }





   


    public function getBlock(Request $request)
    {
        $d_name = $request->post('d_name');

        $block = Address::select('Block_Name')->where('District_Name', $d_name)->distinct()->get();
        $html = '<option value="">Select your  Block</option>';
        foreach ($block as $list) {
            $html .= '<option value="' . $list->Block_Name . '">' . $list->Block_Name . '</option>';
        }
        // Add the "Other" option
        $html .= '<option value="other">Other Block</option>';
        echo $html;
    }

    public function getPanchayat(Request $request)
    {
        $b_name = $request->post('b_name');

        $Panchayat = Address::select('Panchayat_Name')->where('Block_Name', $b_name)->distinct()->get();
        $html = '<option value="">Select your  Panchayat</option>';
        foreach ($Panchayat as $list) {
            $html .= '<option value="' . $list->Panchayat_Name . '">' . $list->Panchayat_Name . '</option>';
        }
        // Add the "Other" option
        $html .= '<option value="other">Other Panchayat</option>';
        echo $html;
    }
    public function getVillage(Request $request)
    {
        $p_name = $request->post('p_name');

        $Village = Address::select('Village_Name')->where('Panchayat_Name', $p_name)->distinct()->get();

        $html = '<option value="">Select your Village</option>';

        foreach ($Village as $list) {
            $html .= '<option value="' . $list->Village_Name . '">' . $list->Village_Name . '</option>';
        }

        // Add the "Other" option
        $html .= '<option value="other">Other Village</option>';

        echo $html;
    }
    
    
    //new controller uploaded

    
    





 //leads
 public function Crud()
 {
     $roles = Role::whereNotIn('slug', ['super admin'])->get();
     return view('Crud.create', compact('roles'));
 }


 public function generateCrud(Request $request)
 {
    $ModelName = ucfirst(strtolower($request->input('table_name')));

     $tableName = strtolower($request->input('table_name'));
     $crud = strtolower($request->input('table_name'));
     // Check if the table name ends with 's'
    // if (substr($tableName, -1) === 's') {
      //   $tableName .= 'es';  // Append 'es' to the table name
   //  } else {
    //     $tableName .= 's';   // Append 's' to the table name
   //  }
  // Simple pluralization - just add 's' to most words
$specialCases = ['s', 'x', 'z']; // Add more if needed
$lastLetter = substr($tableName, -1);

if (in_array($lastLetter, $specialCases)) {
    $tableName .= 'es';
} else {
    $tableName .= 's'; // This will fix your issue
}

     // Generate Model
     Artisan::call("make:model {$ModelName}");

     // Add HasFactory and $guarded properties to the generated model
     $modelPath = app_path("Models/{$ModelName}.php");
     if (file_exists($modelPath)) {
         $modelContent = <<<EOD
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class {$ModelName} extends Model
{
 use HasFactory;

 protected \$guarded = [];
}
EOD;

         file_put_contents($modelPath, $modelContent);
         Log::info("Model created at {$modelPath}");
     } else {
         Log::error("Failed to create model for {$ModelName}.");
         return redirect()->back()->with('error', "Failed to create model for {$ModelName}.");
     }
     //dd($tableName);
     $controllerName = ucfirst($crud) . 'Controller';
     $controllerNamespace = "App\\Http\\Controllers\\{$controllerName}";
     $methodName = "{$tableName}.index"; // Ensuring the method name aligns with the table name


     $roleName = strtolower($request->input('role'));

     // Generate a unique migration name
     $timestamp = date('Y_m_d_His');
     $migrationClassName = "Create" . ucfirst($tableName) . "Table";
     $migrationPath = database_path('migrations');
     $migrationFilePath = "$migrationPath/{$timestamp}_create_{$tableName}_table.php";

     $controllerName = ucfirst($crud) . 'Controller';
     $controllerNamespace = "App\\Http\\Controllers\\{$controllerName}";
     $methodName = "{$tableName}.index";

     $roleName = strtolower($request->input('role'));

     // Generate Controller
     $controllerPath = app_path("Http/Controllers/{$controllerName}.php");

     $controllerContent = <<<EOD
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\\{$ModelName};
use Illuminate\Support\Facades\Storage;

class {$controllerName} extends Controller
{
    public function index()
    {
        \${$crud} = {$ModelName}::latest()->get();
        return view('{$crud}.index', compact('{$crud}'));
    }

    public function store(Request \$request)
    {
        // Validate the incoming data
        \$validatedData = \$request->validate([
            'name' => 'required',
            'description' => 'nullable|string',
             'status' => 'nullable|string',
            'pdf' => 'required', // Ensures the file is a PDF with max size 2MB
        ]);

      


        
        // Store the PDF file if provided
        \$filePath = null;
        if (\$request->hasFile('pdf')) {
            \$originalName = \$request->file('pdf')->getClientOriginalName();
            \$filePath = \$request->file('pdf')->storeAs('pdfs', \$originalName, 'public');
        }


        // Create a new record
        {$ModelName}::create([
            'name' => \$request->name,
            'description' => \$request->description,
             'status' => \$request->status,
            'pdf' => \$filePath,
        ]);

        return redirect()->route('{$methodName}')->with('success', '{$crud} added successfully.');
    }

    public function edit(\$id)
    {
        \${$crud} = {$ModelName}::findOrFail(\$id);
        return response()->json(\${$crud});
    }

    public function update(Request \$request, \$id)
    {
        \${$crud} = {$ModelName}::where('id',\$request->id)->first();

        // Validate the incoming data
        \$validatedData = \$request->validate([
            'name' => 'required',
            'description' => 'nullable|string',
              'status' => 'nullable|string',
            'pdf' => 'nullable', // Allows optional PDF upload
        ]);

          // Update the PDF file if provided
        if (\$request->hasFile('pdf')) {
            // Delete the old file if it exists
            if (\${$crud}->pdf) {
                Storage::disk('public')->delete(\${$crud}->pdf);
            }

            // Store the new file with original name
            \$originalName = \$request->file('pdf')->getClientOriginalName();
            \$filePath = \$request->file('pdf')->storeAs('pdfs', \$originalName, 'public');
            \${$crud}->pdf = \$filePath;
        }

        // Update other fields
        \${$crud}->name = \$request->name;
        \${$crud}->description = \$request->description;
         \${$crud}->status = \$request->status;
        \${$crud}->save();

        return redirect()->route('{$methodName}')->with('success', '{$crud} updated successfully.');
    }

    public function destroy(\$id)
    {
        \$record = {$ModelName}::findOrFail(\$id);

        // Delete the associated PDF file if it exists
        if (\$record->pdf) {
            Storage::disk('public')->delete(\$record->pdf);
        }

        // Delete the record
        \$record->delete();

        return redirect()->route('{$methodName}')->with('success', '{$crud} deleted successfully.');
    }
}

EOD;

     if (!file_exists($controllerPath)) {
         file_put_contents($controllerPath, $controllerContent);
         Log::info("Controller created at {$controllerPath}");
     }
     // Create the View Files
     $viewDirectoryPath = resource_path("views/{$crud}");
     if (!file_exists($viewDirectoryPath)) {
         mkdir($viewDirectoryPath, 0755, true); // Create the directory if it doesn't exist
     }
     $viewPath = "{$viewDirectoryPath}/index.blade.php";
     if (!file_exists($viewPath)) {
         $indexContent = <<<EOD
@extends('layouts.master')

@section('title')
    $ModelName List
@endsection

@section('page-css')
   
@endsection

@section('main-content')
<div class="main-container container-fluid">
    <div class="page-header">
        <h1 class="page-title">$ModelName List</h1>
        <div>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">$ModelName</li>
            </ol>
        </div>
    </div>

    <div id="responseMessage" class="alert d-none" role="alert"></div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">$ModelName List</h3>
                    <a href="#" class="btn btn-info" data-toggle="modal" data-target="#addModal">
                        Add $ModelName <i class="side-menu__icon fe fe-plus"></i>
                    </a>
                </div>
                <div class="card-body pt-4">
                    <!-- Add Modal -->
                    <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addModalLabel">Add $ModelName</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="addForm" method="POST" action="{{ route('{$tableName}.store') }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="name">Name</label>
                                            <input type="text" class="form-control" id="name" name="name" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="pdf">Upload PDF</label>
                                            <input type="file" class="form-control" id="pdf" name="pdf" accept="application/pdf" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="status">Status</label>
                                            <select id="status" class="form-control" name="status" required>
                                                <option value="">Select Status</option>
                                                <option value="Active">Active</option>
                                                <option value="Deactive">Deactive</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Add</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editModalLabel">Edit $ModelName</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="editForm" method="POST" action="{{ route('{$tableName}.update', 'id') }}" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="edit_name">Name</label>
                                            <input type="text" class="form-control" id="edit_name" name="name" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_pdf">Upload PDF</label>
                                            <input type="file" class="form-control" id="edit_pdf" name="pdf" accept="application/pdf">
                                            <small id="currentPdf" class="form-text text-muted">
                                                <a href="" target="_blank" id="currentPdfLink">View current PDF</a>
                                            </small>
                                        </div>
                                        <div class="form-group">
                                            <label for="edit_status">Status</label>
                                            <select id="edit_status" class="form-control" name="status" required>
                                                <option value="">Select Status</option>
                                                <option value="Active">Active</option>
                                                <option value="Deactive">Deactive</option>
                                            </select>
                                        </div>
                                        <input type="hidden" name="id" id="edit_id">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Data Table -->
                    <div class="table-responsive">
                        <table id="data-table" class="table table-bordered text-nowrap mb-0">
                            <thead class="border-top">
                                <tr style="background-color:#438fd6;">
                                    <th style="color: white; width: 25px !important;">Sl No.</th>
                                    <th style="color: white;">Name</th>
                                    <th style="color: white;">PDF</th>
                                    <th style="color: white;">Status</th>
                                    <th style="color: white;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse (\${$crud} as \${$tableName})
                                    <tr>
                                        <td>{{ \$loop->iteration }}</td>
                                        <td>{{ \${$tableName}->name }}</td>
                                        <td>
                                            @if ( \${$tableName}->pdf)
                                                <a href="{{ asset('storage/app/public/' .\${$tableName}->pdf) }}" target="_blank">View PDF</a>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>{{ \${$tableName}->status }}</td>
                                        <td>
                                            <div class="d-flex">
                                                <a href="#" class="btn btn-sm btn-icon btn-primary mx-1 editbtn"
                                                    data-id="{{ \${$tableName}->id }}"
                                                    data-name="{{ \${$tableName}->name }}"
                                                    data-pdf="{{ asset('storage/app/public/' . \${$tableName}->pdf) }}"
                                                    data-status="{{ \${$tableName}->status }}">
                                                    <span class="fe fe-edit fs-14">Edit</span>
                                                </a>
                                                <a href="#" class="btn btn-sm btn-icon btn-danger deleteclick"
                                                    onclick="deletedata('delete-form-{{ \${$tableName}->id }}')"
                                                    data-id="delete-form-{{ \${$tableName}->id }}" data-toggle="tooltip"
                                                    data-placement="top" title="Want To Delete !!!">
                                                    <span class="fe fe-trash-2 fs-14">Delete</span>
                                                    <form method="post"
                                                        action="{{ route('{$tableName}.destroy', \${$tableName}->id) }}"
                                                        id="delete-form-{{ \${$tableName}->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No record found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('bottom-js')

<script>
    $(document).ready(function() {
        $('#data-table').DataTable();

        window.deletedata = function(id) {
            swal({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0CC27E',
                cancelButtonColor: '#FF586B',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, cancel!',
                confirmButtonClass: 'btn btn-success mr-5',
                cancelButtonClass: 'btn btn-danger',
                buttonsStyling: false
            }).then(function() {
                $('#' + id).submit();
            }, function(dismiss) {
                if (dismiss === 'cancel') {
                    swal('Cancelled', 'Your record is safe :)', 'error');
                }
            });
        };

        $(document).on('click', '.editbtn', function() {
            var id = $(this).data('id');
            var name = $(this).data('name');
            var pdf = $(this).data('pdf');
            var status = $(this).data('status');

            $('#edit_id').val(id);
            $('#edit_name').val(name);
            $('#edit_status').val(status);
            if (pdf) {
                $('#currentPdf').removeClass('d-none');
                $('#currentPdfLink').attr('href', pdf);
            } else {
                $('#currentPdf').addClass('d-none');
            }

            $('#editModal').modal('show');
        });
    });
</script>
@endsection
EOD;

         file_put_contents($viewPath, $indexContent);
         Log::info("Index view created at {$viewPath}");
     }

     // Check for existing migration file
     if (file_exists($migrationFilePath)) {
         Log::error("Migration for table '{$tableName}' already exists.");
         return redirect()->back()->with('error', "Migration for table '{$tableName}' already exists.");
     }

     // Define the migration content
     $migrationContent = <<<EOD
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class {$migrationClassName} extends Migration
{
 public function up()
 {
     Schema::create('{$tableName}', function (Blueprint \$table) {
         \$table->id();
         \$table->string('name')->nullable();
         \$table->string('description')->nullable();
         \$table->string('pdf')->nullable();
         \$table->string('image')->nullable();
         \$table->string('status')->nullable();
         \$table->timestamps();
     });
 }

 public function down()
 {
     Schema::dropIfExists('{$tableName}');
 }
}
EOD;

     // Save the migration content to a file
     if (file_put_contents($migrationFilePath, $migrationContent) === false) {
         Log::error("Failed to create migration file for table '{$tableName}'.");
         return redirect()->back()->with('error', "Failed to create migration file for table '{$tableName}'.");
     }

     Log::info("Migration file created for table '{$crud}': {$migrationFilePath}");

     // Step 2: Run Migration
     try {
         Artisan::call('migrate');
         Log::info("Migration executed for table '{$tableName}'.");
     } catch (\Exception $e) {
         Log::error("Migration failed for table '{$tableName}': " . $e->getMessage());
         return redirect()->back()->with('error', "Migration failed for table '{$crud}'.");
     }

     $adminRoutesPath = base_path('routes/admin.php');

     // Read the existing content of admin.php
     $adminRoutesContent = file_get_contents($adminRoutesPath);

     // Check if the middleware group for 'auth' exists
     $middlewareGroupStart = "Route::middleware(['auth'])->group(function () {";
     $middlewareGroupEnd = "});";

     if (strpos($adminRoutesContent, $middlewareGroupStart) === false) {
         // Append the middleware group at the end if it doesn't exist
         $adminRoutesContent .= PHP_EOL . $middlewareGroupStart . PHP_EOL . $middlewareGroupEnd . PHP_EOL;
     }

     // Create the resource route with the fully qualified controller name
     $resourceRoute = "Route::resource('{$tableName}', {$controllerNamespace}::class);";

     // Check if the resource route already exists within the middleware group
     if (strpos($adminRoutesContent, $resourceRoute) !== false) {
         return redirect()->back()->with('error', "Route for '{$controllerNamespace}' already exists in admin.php.");
     }

     // Insert the new route inside the middleware group
     $newContent = preg_replace(
         "/(" . preg_quote($middlewareGroupStart) . ")(.*)(" . preg_quote($middlewareGroupEnd) . ")/s",
         "$1\n    " . $resourceRoute . "\n$2$3",
         $adminRoutesContent
     );

     // Save the updated routes file
     if (file_put_contents($adminRoutesPath, $newContent) !== false) {
         Log::info("Added the resource route for {$controllerNamespace} to admin.php within the auth middleware group.");
     } else {
         Log::error("Failed to update admin.php with the new resource route.");
         return redirect()->back()->with('error', "Failed to update admin.php.");
     }

     // Proceed with adding the sidebar menu item
     $sidebarPath = resource_path('views/layouts/admin/sidebar.blade.php');
     $sidebarContent = file_get_contents($sidebarPath);

     // Check if the menu item already exists in the sidebar
     if (strpos($sidebarContent, "href=\"{{ route('{$methodName}') }}\"") !== false) {
         return redirect()->back()->with('error', "Menu item already exists in the sidebar.");
     }

     // Create a new menu block
     $newMenuBlock = <<<EOD
 @can('{$roleName}')
     <li class="nav-item">
 <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('{$methodName}') }}">
     <i class="nav-icon i-Management"></i>
     <span class="item-name">{$ModelName}</span>
 </a>
</li>
 @endcan
EOD;

     // Check if the Master Data Placeholder exists in the sidebar
     $masterDataPlaceholder = '<!-- Master Data Placeholder -->';

     if (strpos($sidebarContent, $masterDataPlaceholder) === false) {
         $masterDataBlock = <<<EOD

         <div class="sidebar-left-secondary rtl-ps-none" data-perfect-scrollbar data-suppress-scroll-x="true">
   

         <ul class="childNav" data-parent="Master">
               
     {$newMenuBlock}
     <!-- Additional Master Data items will be injected here -->
   


<li class="nav-item">
 <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('Crud') }}">
     <i class="nav-icon i-Management"></i>
     <span class="item-name">Master Crud</span>
 </a>
</li>
 </ul>
</li>
EOD;

         $sidebarContent .= $masterDataBlock;
     } else {
         $sidebarContent = str_replace($masterDataPlaceholder, $newMenuBlock . PHP_EOL . $masterDataPlaceholder, $sidebarContent);
     }

     // Save the updated sidebar file
     if (file_put_contents($sidebarPath, $sidebarContent) !== false) {
         Log::info("Added the new CRUD menu item to the Master Data section in the sidebar.");
     } else {
         Log::error("Failed to update the sidebar with the new menu item.");
         return redirect()->back()->with('error', "Failed to update the sidebar.");
     }

     return redirect()->back()->with('success', "CRUD operations generated, and menu item added to the sidebar under Master Data successfully!");
 }

// ravi 08-10-2024


  public function letestnews(Request $request)
    {

       
        // if (Auth::user()->type == "super admin") {
            $users = User::latest()->get();
        // }
        // if (Auth::user()->type == "admin") {
            $users = User::whereNotIn('id', [Auth::user()->id])->latest()->get();
        // }
        LogActivity::addToLog('Users Viewed', 'View');
        return view('letestnews.letestnews', compact('users'));
    }

    public function logo(Request $request)
    {
        $logo = logo::first();
        return view('basicsetting.logo', compact('logo'));
    }

    public function update_logo(Request $request, $id)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $logo = logo::find($id);

        if (!$logo) {
            return redirect()->back()->with('error', 'Logo not found. by post');
        }
        // dd($request);
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/logo'), $imageName);
            $logo->image = $imageName; // Update the image field
        }

        $logo->save();
        return redirect()->back()->with('success', 'Logo updated successfully.');
    }
    
    public function sliders(Request $request)
{
    $slider = slider::all(); // Use PascalCase for model name
    
    // Uncomment this line if you want to debug
    // dd($slider);
    
    return view('basicsetting.slider', compact('slider'));
}


    // public function slider(Request $request)
    // {
    //     $slider = slider::all();
    //     dd($slider);

    //     return view('basicsetting.slider',compact('slider'));
    // }
    public function storeslider(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Adjust as needed
        ]);

        // Handle file upload
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('images'), $imageName);
        }

        // Save the item to the database
        // Assuming you have an Item model
        $item = new slider();
        $item->name = $request->name;
        $item->image = $imageName; // or $item->image = 'images/'.$imageName;
        $item->save();

        return redirect()->back()->with('success', 'Slider added successfully.');
    }
    public function deleteslider($id)
        {
            $item = slider::find($id);
            
            if ($item) {
                $item->is_deleted = 1; // Mark as deleted
                $item->save();

                return response()->json(['success' => true, 'message' => 'Item deleted successfully.']);
            }

            return response()->json(['success' => false, 'message' => 'Item not found.'], 404);
        }
        public function activeslider($id)
        {
            $item = slider::find($id);
            
            if ($item) {
                $item->status = 0; // Mark as incative
                $item->save();

                return redirect()->back()->with('success', 'Slider Inactive successfully.');
            }

            return response()->json(['success' => false, 'message' => 'Item not found.'], 404);
        }
        public function inactiveslider($id)
        {
            $item = slider::find($id);
            
            if ($item) {
                $item->status = 1; // Mark as deleted
                $item->save();

                return redirect()->back()->with('success', 'Slider Active successfully.');
            }

            return response()->json(['success' => false, 'message' => 'Item not found.'], 404);
        }


        public function editslider($id)
        {
            $slider = slider::find($id);
            
            if (!$slider) {
                return redirect()->back()->with('error', 'Slider not found.');
            }
            
            return response()->json($slider);
        }

        public function updateslider(Request $request, $id)
        {
            $request->validate([
                'name' => 'required|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Image validation rules
            ]);
            // dd($id);


            $slider = slider::find($id);

            if (!$slider) {
                return redirect()->back()->with('error', 'Slider not found. by post');
            }

            $slider->name = $request->name;

            if ($request->hasFile('image')) {
                $imageName = time() . '.' . $request->image->extension();
                $request->image->move(public_path('images'), $imageName);
                $slider->image = $imageName; // Update the image field
            }

            $slider->save();

            return redirect()->route('slider')->with('success', 'Slider updated successfully.');
        }


    
    public function contactus(Request $request)
    {
        
        $contactus = contactus::first();


        return view('basicsetting.contactus',compact('contactus'));
    }


    public function update_contactus(Request $request, $id)
        {
            // Validate the incoming request data
            $request->validate([
                'title' => 'required|string|max:550',
                'description' => 'required|string',
            ]);
            // dd($request);

            // Find the contactus entry and update it
            $contactUs = contactus::findOrFail($id);
            $contactUs->title = $request->title;
            $contactUs->description = $request->description; // Update with the new body text
            $contactUs->save();

            return redirect()->back()->with('success', 'Contact Us details updated successfully.');
        }

        public function about(Request $request)
            {
                $about = about::first();

                return view('basicsetting.about',compact('about'));
            }

        public function update_about(Request $request, $id)
        {

            $about = about::findOrFail($id);
            $about->mobile = $request->mobile;
            $about->email = $request->email;
            $about->mapaddress = $request->mapaddress;
            $about->address = $request->address; // Update with the new body text
            $about->save();

            return redirect()->back()->with('success', 'About details updated successfully.');
        }



    

    
    
    
        // Notification
    
    
    
    
    
    
        public function notification(Request $request)
    {
        $notify = notification::latest()->get();
        return view('notification.notification', compact('notify'));
    }


    
    
     public function getAll_District(Request $request)
    {
        $d_name = $request->post('d_name');

        $District = Alldistrict::select('District_Name')->where('State_Name', $d_name)->distinct()->get();
        $html = '<option value="">Select your  District Name</option>';
        $html .= '<option value="other">other</option>';
        foreach ($District as $list) {
            $html .= '<option value="' . $list->District_Name . '">' . $list->District_Name . '</option>';
        }
        // Add the "Other" option
       
        echo $html;
    }
}
