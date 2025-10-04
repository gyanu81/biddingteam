<?php

namespace App\Http\Controllers;
// require_once "vendor/autoload.php";
use App\Models\Remainder;
use App\Models\Weather;
use Illuminate\Http\Request;
use App\Models\Dashboard;
use GuzzleHttp\Client;

use App\Models\state;
use App\Models\District;
use App\Models\Call_log;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Storage;

use App\Models\member;
use App\Models\Address;
use App\Models\AddDials;

use App\Models\User;
use App\Models\Role;

use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Models\follow;

use App\Models\lead;
use App\Models\leads_member;

use App\Models\lead_table;

class ApiController extends Controller
{
    
   

    public function logged_user()
    {
        $loggeduser = auth()->user();
        $membername = member::where('memberid', $loggeduser->memberid)->latest()->first();
        $loggeduser->image = asset('upload/product/' . $loggeduser->image);

        return response([
            'user' => $loggeduser,
            'message' => 'Logged User Data',
            'status' => 'success',
            'image' => $loggeduser->image,
            'member' => $membername,
        ]);
    }

    //lead 
    public function userlogin()
    {
        $loggeduser = Auth()->user();
        $membername = User::where('memberid', $loggeduser->memberid)->latest()->first();
        // $loggeduser->image = asset('upload/product/' . $loggeduser->image);

        return response([
            'user' => $loggeduser,
            'message' => 'Logged User Data',
            'status' => 'success',
            'member' => $membername,
        ]);
    }




    // lead varify

    public function verify_user(Request $request)
    {
        $rules = [
            'email' => 'required|email',
            'password' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid input. Please check your email and password.',
            ]);
        }

        $email = $request->input('email');
        $password = $request->input('password');

        $user = User::where('email', $email)->first();

        if ($user) {
            $hashedPasswordFromDatabase = $user->password;


            // Compare the hashed password from the database with the given password
            if (Hash::check($password, $hashedPasswordFromDatabase)) {
                // Password matches, create a token
                $token = $user->createToken($user->id)->plainTextToken;

                return response()->json([
                    'status' => 'success',
                    'token' => $token,
                    'user_id' => $user->id,
                    'profile_status' => $user->profile_status,
                    'message' => 'User login successful',
                ]);
            }
        }

        // If execution reaches here, it means invalid credentials
        return response()->json([
            'status' => 'error',
            'message' => 'Invalid credentials',
        ]);
    }




    // lead dial
    public function all_dial_list()
    {
        $user = auth()->user();
        $currentDate = Carbon::now()->toDateString();
    
        $lead_list = AddDials::where('assigned_to', $user->memberid)
            ->where('call_status', 'pending')
            ->latest()
            ->get();
    
        $AddDials = AddDials::where('assigned_to', $user->memberid)
            ->where('call_status', 'done')
            ->latest()
            ->get();
    
        $allAddDials = AddDials::where('assigned_to', $user->memberid)
            ->latest()
            ->get();
    
        return response([
            'message' => 'lead_list',
            'status' => 'success',
            'District' => $lead_list,
            'allAddDials' => $allAddDials,
            'AddDials' => $AddDials
        ]);
    }
    
    public function today_dial_list()
    {
        $currentDate = Carbon::now()->toDateString();

        $lead_list = AddDials::whereDate('created_at', $currentDate)
            ->where('call_status', 'pending')
            ->latest()
            ->get();

        return response([
            'message' => 'lead_list',
            'status' => 'success',
            'District' => $lead_list
        ]);
    }
    public function tomowrrow_dial_list()
    {
        $currentDate = Carbon::now()->toDateString();

        $lead_list = AddDials::whereDate('created_at', '>', $currentDate)
            ->where('call_status', 'pending')
            ->latest()
            ->get();

        return response([
            'message' => 'lead_list',
            'status' => 'success',
            'District' => $lead_list
        ]);
    }

//get call log
    public function call_log(Request $request)
    {
        $request->validate([
            'Phone' => 'required',
           
        ]);

        $Phone = $request->input('Phone');
        
        $Call_log = Call_log::where('Phone',$Phone)->get();
        $lead = lead::where('Phone',$Phone)->get();
        $Follow = Follow::where('Phone',$Phone)->get();
        $AddDials = AddDials::where('Phone',$Phone)->get();
        return response([
            'message' => 'Call_log',
            'status' => 'success',
            'lead' => $lead,
            'AddDials' => $AddDials,
            'Follow' => $Follow,
            'Call_log' => $Call_log
        ]);
    }
    // lead list
    public function all_lead_list()
    {
        $user = Auth::user();
        $currentDate = Carbon::now()->toDateString();
        $all_lead_list = lead::where('assigned_to', $user->memberid)
                            ->orWhere('memberid', $user->memberid)
                            ->latest()
                            ->get();   
    
        $leadCountArray = [];
    
        foreach ($all_lead_list as $lead) {
            $Call_log_count = Call_log::where('Phone', $lead->Phone)->count();
            $lead->Call_log_count = $Call_log_count; // Add Call_log_count to the lead object
        }
    
        return response([
            'message' => 'lead_list',
            'status' => 'success',
            'all_lead_list' => $all_lead_list,
        ]);
    }
    
    
    public function today_lead_list()
    {
        $user = Auth::user();
        $currentDate = Carbon::now()->toDateString();
        $today_lead_list = lead::where('assigned_to', $user->memberid)
                                ->orWhere('memberid', $user->memberid)
                                ->whereDate('Lead_Date', $currentDate)
                                ->latest()
                                ->get();
    
        $leadCountArray = [];
    
        foreach ($today_lead_list as $lead) {
            $Call_log_count = Call_log::where('Phone', $lead->Phone)
                                        ->whereDate('created_at', $currentDate)
                                        ->count();
            $lead->Call_log_count = $Call_log_count;
        }
    
        return response([
            'message' => 'lead_list',
            'status' => 'success',
            'today_lead_list' => $today_lead_list,
        ]);
    }
    
    public function tomorrow_lead_list()
    {
        $user = Auth::user();
        $currentDate = Carbon::now()->toDateString();
    
        $tomorrow_lead_list = lead::whereDate('Lead_Date', '>', $currentDate)
                                  ->where('assigned_to', $user->memberid)
                                  ->orWhere('memberid', $user->memberid)
                                  ->latest()
                                  ->get();
    
        $leadCountArray = [];
    
        foreach ($tomorrow_lead_list as $lead) {
            $Call_log_count = Call_log::where('Phone', $lead->Phone)
                                      ->whereDate('created_at', Carbon::tomorrow())
                                      ->count();
            $lead->Call_log_count = $Call_log_count;
        }
    
        return response([
            'message' => 'lead_list',
            'status' => 'success',
            'tomorrow_lead_list' => $tomorrow_lead_list,
        ]);
    }
    
//fowlow up

// lead list
public function all_followup_list()
{
    $user = Auth::user();
    $currentDate = Carbon::now()->toDateString();
    $all_followup_list = Follow::where('memberid', $user->memberid)->latest()->get();
    
    // Initialize an array to hold both the follow-up items and their call log counts
    $followupsWithCounts = [];
    
    // Iterate over each follow-up item
    foreach ($all_followup_list as $follow) {
        // Calculate the call log count for each follow-up item
        $callLogCountForFollow = Call_log::where('Phone', $follow->Phone)->count();
        
        // Add the call log count to the follow-up item
        $follow->Call_log_count = $callLogCountForFollow;
        
        // Add the follow-up item (with its call log count) to the array
        $followupsWithCounts[] = $follow;
    }
    
    return response([
        'message' => 'lead_list',
        'status' => 'success',
        'all_followup_list' => $followupsWithCounts
    ]);
}

public function today_followup_list()
{
    $user = Auth::user();
    $currentDate = Carbon::now()->toDateString();

    $today_followup_list = Follow::whereDate('followup_Time', $currentDate)
        ->where('memberid', $user->memberid)
        ->latest()
        ->get();
    
    // Initialize the total call log count
    $totalCallLogCount = 0;

    // Loop through each follow-up to calculate the total call log count
    foreach ($today_followup_list as $followup) {
        $totalCallLogCount += Call_log::where('Phone', $followup->Phone)
            ->whereDate('call_datetime', $currentDate)
            ->count();
    }

    // Include the total call log count in each follow-up object
    foreach ($today_followup_list as $followup) {
        $followup->Call_log_count = $totalCallLogCount;
    }

    return response([
        'message' => 'followup_list',
        'status' => 'success',
        'today_followup_list' => $today_followup_list
    ]);
}

public function tomorrow_followup_list()
{
    $user = Auth::user();
    $currentDate = Carbon::now()->toDateString();
   
    // Get follow-ups scheduled for tomorrow
    $tomorrow_followup_list = Follow::whereDate('followup_Time', '>', $currentDate)
        ->where('memberid', $user->memberid)
        ->latest()
        ->get();
    
    // Initialize the total call log count
    $totalCallLogCount = 0;

    // Loop through each follow-up to calculate the total call log count
    foreach ($tomorrow_followup_list as $followup) {
        $totalCallLogCount += Call_log::where('Phone', $followup->Phone)
            ->whereDate('call_datetime', '>', $currentDate)
            ->count();
    }

    // Include the total call log count in each follow-up object
    foreach ($tomorrow_followup_list as $followup) {
        $followup->Call_log_count = $totalCallLogCount;
    }

    return response([
        'message' => 'followup_list',
        'status' => 'success',
        'Call_log_count' => $totalCallLogCount,
        'tomorrow_followup_list' => $tomorrow_followup_list
    ]);
}




   

    //after call end by user
    public function call_feedback_post(Request $request)
{
    $currentDateTime = Carbon::now();

    $user = Auth::user();
    $addleads = null;

    if ($request->feedback_status == 'No_Requirement' || $request->feedback_status == 'Not_Contactable'|| $request->feedback_status == 'Not_reachable' || $request->feedback_status == 'No_is_not_able_to_call'|| $request->feedback_status == 'Call_Back' || $request->feedback_status == 'Follow_Up' || $request->feedback_status == 'Intersted' || $request->feedback_status == 'work_in_processing') {
       
        $existingLead = lead::where('Phone', $request->Phone)->first();

        if (!$existingLead) {
            // If the lead doesn't exist, create a new one
            $addleads = new lead;
            $addleads->Name = $request->Name;
            $addleads->Phone = $request->Phone;
            $addleads->feedback_status = $request->feedback_status;
            $addleads->priority = $request->priority;
            $addleads->Remarks = $request->Remarks;
            $addleads->Est_budget = $request->Est_budget;
            $addleads->followup_Time = $request->followup_Time;
            $addleads->Lead_Date = $request->Lead_Date;
            $addleads->memberid = $user->memberid;
            $addleads->call_duration = $request->call_duration;
            $addleads->save();
        } else {
            // If the lead exists, update its information
            $existingLead->Name = $request->Name;
            $existingLead->feedback_status = $request->feedback_status;
            $existingLead->priority = $request->priority;
            $existingLead->Remarks = $request->Remarks;
            $existingLead->Est_budget = $request->Est_budget;
            $existingLead->followup_Time = $request->followup_Time;
            $existingLead->Lead_Date = $request->Lead_Date;
            $existingLead->call_duration = $request->call_duration;
            $existingLead->save();
        }
    
    } elseif ($request->feedback_status == 'Call_Back' || $request->feedback_status == 'Follow_Up' || $request->feedback_status == 'Intersted') {
        $addleads = new Follow;
        $addleads->Name = $request->Name;
        $addleads->Phone = $request->Phone;
        $addleads->feedback_status = $request->feedback_status;
        $addleads->priority = $request->priority;
        $addleads->Remarks = $request->Remarks;
        $addleads->Est_budget = $request->Est_budget;
        $addleads->followup_Time = $request->followup_Time;
        $addleads->Lead_Date = $request->Lead_Date;
        $addleads->memberid = $user->memberid;
        $addleads->call_duration = $request->call_duration;
       
        $addleads->save();
    }

    if ($request->feedback_status == 'No_Requirement' || $request->feedback_status == 'Not_Contactable'|| $request->feedback_status == 'Not_reachable' || $request->feedback_status == 'No_is_not_able_to_call'|| $request->feedback_status == 'Call_Back' || $request->feedback_status == 'Follow_Up' || $request->feedback_status == 'Intersted' || $request->feedback_status == 'work_in_processing') {
        $lead_list = AddDials::where('phone', $request->Phone)->where('memberid', $user->memberid)->first();
        if ($lead_list) {
            $lead_list->call_status = 'done';
            $lead_list->save();
        }
    }
    $addleads = new Call_log;
    $addleads->Name = $request->Name;
    $addleads->Phone = $request->Phone;
    $addleads->feedback_status = $request->feedback_status;
    $addleads->priority = $request->priority;
    $addleads->Remarks = $request->Remarks;
    $addleads->call_datetime = $currentDateTime;
    $addleads->Source = $request->Source;
    $addleads->assigned_to = $request->assigned_to;
   
    $addleads->memberid = $user->memberid;
    $addleads->call_type = $request->call_type;
    $addleads->call_startTime = $request->call_startTime; // Assuming you have the start time in Unix timestamp format
    $addleads->call_duration = $request->call_duration; // Assuming you have the call duration in the format 00:00:11

// Parse call duration into seconds
$durationParts = explode(':', $addleads->call_duration);
$durationSeconds = ($durationParts[0] * 3600) + ($durationParts[1] * 60) + $durationParts[2]; // Convert hours and minutes to seconds and add seconds

// Calculate call_EndTime
$startTime = strtotime($addleads->call_startTime); // Convert start time to Unix timestamp
$endTime = $startTime + $durationSeconds; // Add call duration to start time to get end time

$addleads->call_EndTime = date('Y-m-d H:i:s', $endTime); // Format end time as desired (e.g., Y-m-d H:i:s)

    $addleads->save();
    return response([
        'addleads' => $addleads,
        'message' => 'State information',
        'status' => 'success',
    ]);

    $client = new Client();
        
    $response = $client->post('https://api.whatsapp.com/send', [
        'form_params' => [
            'phone' => 'PHONE_NUMBER', // Replace with recipient's phone number
            'text' => 'Your message here' // Replace with your message
        ]
    ]);

    // Handle response
    $statusCode = $response->getStatusCode();
    $body = $response->getBody()->getContents();

    // Process response as needed
    if ($statusCode == 200) {
        // Message sent successfully
        // Log or perform further actions
        return response()->json(['message' => 'WhatsApp message sent successfully']);
    } else {
        // Failed to send message
        // Handle error
        return response()->json(['error' => 'Failed to send WhatsApp message'], $statusCode);
    }
}
public function Lead_call_feedback_post(Request $request)
{
    $currentDateTime = Carbon::now();

    $user = Auth::user();
    $addleads = null;

    $addleads = lead::where('Phone',$request->Phone)->first();
    $addleads->call_duration = $request->call_duration;
    $addleads->lead_status = 'done';
    $addleads->save();
    if ($request->feedback_status == 'Call_Back' || $request->feedback_status == 'Follow_Up' || $request->feedback_status == 'Intersted') {
        $addleads = new Follow;
        $addleads->Name = $request->Name;
        $addleads->Phone = $request->Phone;
        $addleads->feedback_status = $request->feedback_status;
        $addleads->priority = $request->priority;
        $addleads->Remarks = $request->Remarks;
        $addleads->Est_budget = $request->Est_budget;
        $addleads->followup_Time = $request->followup_Time;
        $addleads->Lead_Date = $request->Lead_Date;
        $addleads->memberid = $user->memberid;
        $addleads->call_duration = $request->call_duration;
        $addleads->save();
    }

   
    $addleads = new Call_log;
    $addleads->Name = $request->Name;
    $addleads->Phone = $request->Phone;
    $addleads->feedback_status = $request->feedback_status;
    $addleads->priority = $request->priority;
    $addleads->Remarks = $request->Remarks;
    $addleads->call_datetime = $currentDateTime;
    $addleads->Source = $request->Source;
    $addleads->assigned_to = $request->assigned_to;
   
    $addleads->memberid = $user->memberid;
    $addleads->call_type = $request->call_type;
    $addleads->call_startTime = $request->call_startTime; // Assuming you have the start time in Unix timestamp format
    $addleads->call_duration = $request->call_duration; // Assuming you have the call duration in seconds
  // Assuming you have the call duration in the format 00:00:11

// Parse call duration into seconds
$durationParts = explode(':', $addleads->call_duration);
$durationSeconds = ($durationParts[0] * 3600) + ($durationParts[1] * 60) + $durationParts[2]; // Convert hours and minutes to seconds and add seconds

// Calculate call_EndTime
$startTime = strtotime($addleads->call_startTime); // Convert start time to Unix timestamp
$endTime = $startTime + $durationSeconds; // Add call duration to start time to get end time

$addleads->call_EndTime = date('Y-m-d H:i:s', $endTime); // Format end time as desired (e.g., Y-m-d H:i:s)

    $addleads->save();
    return response([
        'addleads' => $addleads,
        'message' => 'State information',
        'status' => 'success',
    ]);
}

public function follow_call_feedback_post(Request $request)
{
    $currentDateTime = Carbon::now();

    $user = Auth::user();
    $addleads = null;
    $addleads = Follow::where('Phone',$request->Phone)->first();
    $addleads->call_duration = $request->call_duration;
    $addleads->followup_status = 'done';
    $addleads->save();
    
    $addleads = new Call_log;
    $addleads->Name = $request->Name;
    $addleads->Phone = $request->Phone;
    $addleads->feedback_status = $request->feedback_status;
    $addleads->priority = $request->priority;
    $addleads->Remarks = $request->Remarks;
    $addleads->call_datetime = $currentDateTime;
    $addleads->Source = $request->Source;
    $addleads->assigned_to = $request->assigned_to;
   
    $addleads->memberid = $user->memberid;
    $addleads->call_type = $request->call_type;
    $addleads->call_startTime = $request->call_startTime; // Assuming you have the start time in Unix timestamp format
    $addleads->call_duration = $request->call_duration; // Assuming you have the call duration in seconds
    
   
// Parse call duration into seconds
$durationParts = explode(':', $addleads->call_duration);
$durationSeconds = ($durationParts[0] * 3600) + ($durationParts[1] * 60) + $durationParts[2]; // Convert hours and minutes to seconds and add seconds

// Calculate call_EndTime
$startTime = strtotime($addleads->call_startTime); // Convert start time to Unix timestamp
$endTime = $startTime + $durationSeconds; // Add call duration to start time to get end time

$addleads->call_EndTime = date('Y-m-d H:i:s', $endTime); // Format end time as desired (e.g., Y-m-d H:i:s)

    $addleads->save();
    return response([
        'addleads' => $addleads,
        'message' => 'State information',
        'status' => 'success',
    ]);
}


    // leads
    public function apiadd_leads_post(Request $request)
    {
        $currentDateTime = Carbon::now();
    
        $user = Auth::user();
        
        // Check if a lead with the same phone number exists
        $existingLead = lead::where('Phone', $request->Phone)->first();
    
        if ($existingLead) {
            // If the lead exists, update its information
            $existingLead->update([
                'Name' => $request->Name,
                'Email' => $request->Email,
                'Address' => $request->Address,
                'feedback_status' => $request->feedback_status,
                'priority' => $request->priority,
                'Company_name' => $request->Company_name,
                'Category' => $request->Category,
                'Sources' => $request->Sources,
                'Remarks' => $request->Remarks,
                'followup_Time' => $request->followup_Time,
                'Est_budget' => $request->Est_budget,
                'Lead_Date' => $request->Lead_Date,
                'Lead_Time' => $request->Lead_Time,
                // Add other fields to update as needed
            ]);
    
            return response([
                'addleads' => $existingLead,
                'message' => 'Lead information updated',
                'status' => 'success',
            ]);
        } else {
            // If the lead doesn't exist, create a new one
            $add_leads = new lead;
            $add_leads->Name = $request->Name;
            $add_leads->Phone = $request->Phone;
            $add_leads->Email = $request->Email;
            $add_leads->Address = $request->Address;
            $add_leads->feedback_status = $request->feedback_status;
            $add_leads->priority = $request->priority;
            $add_leads->Company_name = $request->Company_name;
            $add_leads->Category = $request->Category;
            $add_leads->Sources = $request->Sources;
            $add_leads->Remarks = $request->Remarks;
            $add_leads->followup_Time = $request->followup_Time;
            $add_leads->Est_budget = $request->Est_budget;
            $add_leads->Lead_Date = $request->Lead_Date;
            $add_leads->Lead_Time = $request->Lead_Time;
            $add_leads->memberid = $user->memberid;
            $add_leads->save();
          
            return response([
                'addleads' => $add_leads,
                'message' => 'New lead added',
                'status' => 'success',
            ]);
        }
    }
    

    public function apiadd_leads()
    {
        $user = Auth::user();
        $lead = lead::where('memberid', $user->memberid)->latest()->get();

        return response([
            'message' => 'lead_list',
            'status' => 'success',
            'leads' => $lead
        ]);
    }


    // follow_up
    public function apifollow_up_post(Request $request)
    {
        $user = Auth::user();
        $add_leads = new follow;
        $add_leads->Name = $request->Name;
        $add_leads->Phone = $request->Phone;
        $add_leads->Category = $request->Category;
        $add_leads->Remarks = $request->Remarks;
        $add_leads->followup_Time = $request->followup_Time;
        $add_leads->Lead_Date = $request->Lead_Date;
        $add_leads->memberid = $user->memberid;
        $add_leads->save();
        return response([
            'followup' => $add_leads,
            'message' => 'followup information',
            'status' => 'success',

        ]);
    }

    public function apifollowup()
    {
        $user = Auth::user();
        $followup = follow::where('memberid', $user->memberid)->latest()->get();

        return response([
            'message' => 'lead_list',
            'status' => 'success',
            'followup' => $followup
        ]);
    }

    // reamainder
    public function apiremainder()
    {
        $user = Auth::user();
        $rem = Remainder::where('memberid', $user->memberid)->latest()->get();
        return response([
            'message' => 'remainder',
            'status' => 'success',
            'remainders' => $rem
        ]);
    }


    public function apiremainder_up_post(Request $request)
    {
        $user = Auth::user();
        $add_leads = new Remainder;
        $add_leads->memberid = $user->memberid;
        $add_leads->Name = $request->Name;
        $add_leads->Phone = $request->Phone;
        $add_leads->Category = $request->Category;
        $add_leads->Remarks = $request->Remarks;
        $add_leads->followup_Time = $request->followup_Time;
        $add_leads->Lead_Date = $request->Lead_Date;
        $add_leads->save();
        return response([
            'remainders' => $add_leads,
            'message' => 'followup information',
            'status' => 'success',

        ]);
    }





    // State
    public function State()
    {
        //$data=Address::select ('District_Name')->get(); 
        $state = state::get();
        // dd($data);
        return response([
            'message' => 'State information',
            'status' => 'success',
            'District' => $state
        ]);
    }
    // District
    public function getDistrict_name(Request $request)
    {
        $rules = [
            's_name' => 'required'
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false, 'message' => $validator->messages()
            ]);
        }
        $s_name = $request->post('s_name');
        $district = District::select('name')->where('state_id', $s_name)->distinct()->get();

        return response([
            'message' => 'District information',
            'status' => 'success',
            'District' => $district
        ]);
    }










    public function logout_api()
    {
        auth()->user()->tokens()->delete();

        return response([
            'message' => 'Logout Success',
            'status' => 'success'
        ]);
    }


   





    //CRP AND CM LOGIN

    //CRP AND CM LOGIN
    public function Admin_sendOTP(Request $request)
    {

        $rules = [

            'mobileno' => 'required|min:10|max:12|'

        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false, 'message' => $validator->messages()
            ]);
        }
        $apiKey = 'efd31b05-c4f4-11ea-9fa5-0200cd936042';
        $Number = User::where('phone', $request->mobileno)->first();

        if ($Number) {
            $mobileNumber = $Number->phone;
            $otpLength = 6;
            $timeToLive = 300; // TTL in seconds (120 = 2 minutes)

            $headers = [
                'Content-Type' => 'application/x-www-form-urlencoded',
                'cache-control' => 'no-cache'
            ];

            $client = new Client([
                'headers' => $headers
            ]);

            $response = $client->request('POST', "https://2factor.in/API/V1/{$apiKey}/SMS/{$mobileNumber}/AUTOGEN2/OTPTEMPLATE1", [
                'form_params' => [
                    'timeToLive' => $timeToLive
                ]
            ]);

            $data = json_decode($response->getBody());

            $sessionId = $data->Details;
            $timestamp = time(); // Store the timestamp

            // Return the session ID and timestamp to the frontend
            return response()->json([
                'status' => 'success',
                'session_id' => $sessionId,
                'timestamp' => $timestamp
            ]);
        } else if (!$Number) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found'
            ]);
        }
    }
    // public function Admin_verifyOTP(Request $request)
    // {

    //     $rules = [

    //         'session_id' => 'required',
    //         'otp' => 'required',
    //         'timestamp' => 'required',
    //         'mobileno' => 'required|min:10|max:12|'
    //     ];
    //     $validator = Validator::make($request->all(), $rules);
    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status' => false, 'message' => $validator->messages()
    //         ]);
    //     }
    //     // dd($request);
    //     $apiKey = 'efd31b05-c4f4-11ea-9fa5-0200cd936042';
    //     $sessionId = $request->input('session_id');
    //     $userEnteredOtp = $request->input('otp');
    //     $timestamp = $request->input('timestamp');
    //     $phone = $request->input('mobileno');
    //     $currentTime = time();
    //     if (($currentTime - $timestamp) > 120) { // Check if the OTP has expired (120 = 2 minutes)
    //         return response()->json([
    //             'status' => 'error',
    //             'message' => 'OTP has expired'
    //         ]);
    //     } else {
    //         $headers = [
    //             'Content-Type' => 'application/x-www-form-urlencoded',
    //             'cache-control' => 'no-cache',
    //             'Content-Type' => 'text/xml'
    //         ];

    //         $client = new Client([
    //             'headers' => $headers
    //         ]);
    //         try {
    //             $response = $client->request('POST', "https://2factor.in/API/V1/{$apiKey}/SMS/VERIFY/{$sessionId}/{$userEnteredOtp}");
    //             $data = json_decode($response->getBody());

    //             if ($data->Status === 'Success') {
    //                 $user = User::where('phone', $phone)->first();
    //                 if ($user) {

    //                     // Return the token to the user
    //                     $token = $user->createToken($user->id)->plainTextToken;

    //                     return response([
    //                         'token' => $token,
    //                         'user_id' => $user->id,
    //                         'profile_status' => $user->status,
    //                         'message' => 'User login successfully',
    //                         'status' => 'success'
    //                     ]);
    //                 } else if (!$user) {
    //                     //User does not have an account, create a new account for them


    //                     return response([

    //                         'message' => 'User Not found',
    //                         'status' => 'error'
    //                     ]);
    //                 }
    //             } else {

    //                 return response()->json([
    //                     'status' => 'error',
    //                     'message' => 'OTP validation failed',

    //                 ]);
    //             }
    //         } catch (\GuzzleHttp\Exception\ClientException $e) {
    //             $response = $e->getResponse();
    //             $errorMessage = json_decode($response->getBody()->getContents(), true)['Details'];
    //             return response()->json([
    //                 'status' => 'error',
    //                 'message' => $errorMessage
    //             ]);
    //         }
    //     }
    // }

    public function Admin_verifyOTP(Request $request)
    {
        $rules = [
            'email' => 'required|email',
            'password' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->messages(),
            ]);
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Return the token to the user
            $token = $user->createToken($user->id)->plainTextToken;

            return response([
                'token' => $token,
                'user_id' => $user->id,
                'profile_status' => $user->status,
                'message' => 'User login successfully',
                'status' => 'success',
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Invalid email or password',
        ]);
    }

























    public function createToken()
    {
        return Str::random(90);
    }


    // District

    public function District_api()
    {

        //$data=Address::select ('District_Name')->get();
        $data = Address::select('District_Name')->distinct()->get();


        // dd($data);

        return response([
            'message' => 'District information',
            'status' => 'success',
            'District' => $data
        ]);
    }
    // block
    public function getBlock_api(Request $request)
    {

        $rules = [

            'd_name' => 'required'

        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false, 'message' => $validator->messages()
            ]);
        }
        $d_name = $request->post('d_name');

        $block = Address::select('Block_Name')->where('District_Name', $d_name)->distinct()->get();

        return response([
            'message' => 'Block information',
            'status' => 'success',
            'District' => $block
        ]);
    }
    // Panchayat
    public function getPanchayat_api(Request $request)
    {

        $rules = [

            'b_name' => 'required'

        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false, 'message' => $validator->messages()
            ]);
        }
        $b_name = $request->post('b_name');

        $Panchayat = Address::select('Panchayat_Name')->where('Block_Name', $b_name)->distinct()->get();
        return response([
            'message' => 'Panchayat information',
            'status' => 'success',
            'District' => $Panchayat
        ]);
    }
    // Village
    public function getVillage_api(Request $request)
    {

        $rules = [

            'p_name' => 'required'

        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false, 'message' => $validator->messages()
            ]);
        }
        $p_name = $request->post('p_name');

        $Village = Address::select('Village_Name')->where('Panchayat_Name', $p_name)->distinct()->get();

        return response([
            'message' => 'Village information',
            'status' => 'success',
            'District' => $Village
        ]);
    }

    public function whether()
    {
        $wheather = Weather::latest()->first();
        return response(['data' => $wheather]);
    }
}
