<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Role;
use App\Models\Application;
use App\Models\Tender;
use App\Models\Slider;
use App\Models\Department;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\Categories;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
 public function index()
    {
           $tender = Tender::latest()->get();
              $slider= Slider::latest()->get();
        return view('index', compact('tender','slider'));
    }

 public function Vendor_register()
    {
       
        return view('Vendor_register');
    }

 public function loginform()
    {
       
        return view('loginform');
    }







     private function decryptAesPassword($encryptedPassword)
{
    $password = "myStrongSecretKey123!"; // Your passphrase (MUST match the frontend)
    
    // Decode base64
    $data = base64_decode($encryptedPassword);

    // Check if the header says "Salted__"
    $salted = substr($data, 0, 8);
    if ($salted !== "Salted__") {
        Log::error('Missing Salted__ header');
        return false;
    }

    // Extract salt
    $salt = substr($data, 8, 8);

    // Derive key and IV
    $keyAndIv = $this->evpKdf($password, $salt, 32, 16);
    $key = $keyAndIv['key'];
    $iv = $keyAndIv['iv'];

    // Extract ciphertext
    $ciphertext = substr($data, 16);

    // Decrypt
    $decrypted = openssl_decrypt($ciphertext, 'aes-256-cbc', $key, OPENSSL_RAW_DATA, $iv);

    return $decrypted;
}

private function evpKdf($password, $salt, $keyLength, $ivLength)
{
    $dtot = '';
    $d = '';
    while (strlen($dtot) < ($keyLength + $ivLength)) {
        $d = md5($d . $password . $salt, true);
        $dtot .= $d;
    }
    $key = substr($dtot, 0, $keyLength);
    $iv = substr($dtot, $keyLength, $ivLength);

    return ['key' => $key, 'iv' => $iv];
}

  public function Vendor_login(LoginRequest $request)
{
    Log::info('Login attempt', ['email' => $request->email]);

   

    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        
    ]);

    $encodedPassword = $request->password;
  Log::error('request password ', ['password' => $request->password]);
    // Decrypt password
    $decryptedPassword = $this->decryptAesPassword($encodedPassword);
  Log::error('Password decryption ', ['decryptedPassword' => $decryptedPassword]);
    if (!$decryptedPassword) {
        Log::error('Password decryption failed', ['email' => $request->email]);
        \App\Helper\LogActivity::addToLog('Decryption failed for email: ' . $request->email, 'Decryption Failed');

        return redirect()->back()->withErrors([
            'email' => 'Invalid encrypted password. Please try again!',
        ]);
    }

    Log::info('Password decrypted successfully', ['email' => $request->email]);

    $user = User::where('email', $request->email)->first();

    if (!$user) {
        Log::warning('Invalid user login attempt', ['email' => $request->email]);
        \App\Helper\LogActivity::addToLog('Invalid User ID: ' . $request->email, 'Invalid Login');

        return redirect()->back()->withErrors([
            'email' => 'Invalid User Id! Please enter a valid username and password!',
        ]);
    }

    if ($user->is_blocked == '5') {
        Log::warning('Blocked user tried to login', ['email' => $user->email]);
        \App\Helper\LogActivity::addToLog('Blocked user attempted login: ' . $user->email, 'Blocked Login');

        return redirect()->back()->withErrors([
            'email' => 'Your account has been blocked. Please contact the administrator!',
        ]);
    }

    if ($user->locked_until && Carbon::now()->lessThan($user->locked_until)) {
        $lockoutTime = $user->locked_until->diffForHumans();
        Log::warning('Locked out user attempted login', ['email' => $user->email, 'locked_until' => $user->locked_until]);
        \App\Helper\LogActivity::addToLog('Locked out login attempt: ' . $user->email, 'Locked Login');

        return back()->withErrors([
            'email' => "Account locked. Try again in {$lockoutTime}.",
        ]);
    }

    $passwordWithHash = trim($decryptedPassword) . $user->user_hash;

    if (!password_verify($passwordWithHash, $user->password)) {
        $user->increment('failed_attempts');

        $remainingAttempts = 5 - $user->failed_attempts;

        if ($user->failed_attempts >= 5) {
            $user->update([
                'locked_until' => Carbon::now()->addMinutes(15),
            ]);

            Log::warning('Account locked due to failed attempts', ['email' => $user->email]);
            \App\Helper\LogActivity::addToLog('Account locked after failed attempts: ' . $user->email, 'Account Locked');

            return back()->withErrors([
                'email' => 'Account locked due to too many failed attempts. Please try again after 15 minutes.',
            ]);
        }

        Log::warning('Invalid password attempt', ['email' => $user->email, 'remaining_attempts' => $remainingAttempts]);
        \App\Helper\LogActivity::addToLog('Invalid password, remaining attempts ' . $remainingAttempts . ' for ' . $user->email, 'Failed Login');

        return back()->withErrors([
            'email' => "Invalid credentials. {$remainingAttempts} attempt(s) left.",
        ]);
    }

    $user->update([
        'failed_attempts' => 0,
        'locked_until' => null,
    ]);

    Auth::login($user);
    $request->session()->regenerate();

    DB::table('sessions')
        ->where('user_id', $user->id)
        ->where('id', '!=', session()->getId())
        ->delete();

    Log::info('User logged in successfully', ['user_id' => $user->id, 'email' => $user->email]);
    \App\Helper\LogActivity::addToLog('User logged in successfully: ' . $user->email, 'Login Success');

    return redirect()->route('dashboard')
        ->with('status', 'Logged in successfully. All other devices have been logged out.');
}

    /**
     * Logout user
     */
    public function destroy(Request $request)
    {
        \App\Helper\LogActivity::addToLog('Logged Out', 'LogOut');

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('login');
    }

    /**
     * Fetch user by email (custom function)
     */
    protected function getUserByEmail($email)
    {
        return User::where('email', $email)->first();
    }

    /**
     * Decode form data (mimicking core PHP)
     */
    protected function decodeFormData($data)
    {
        return urldecode($data);
    }

    /**
     * Clean strings (mimicking core PHP)
     */
    protected function strclean($string)
    {
        return trim(strip_tags($string));
    }
    public function preview(Request $request)
{
    $data = $request->all(); // Get all form data temporarily

    return view('applications_form_preview', compact('data'));
} 
public function applications_form_post(Request $request)

      {

      //  DD($request);
    $validated = $request->validate([
        'applied_in_adv' => 'required',
        'subject' => 'required|in:English,Maths,Hindi,Agriculture',
        'name' => 'required|string',
        'gender' => 'required|in:Male,Female',
        'dob' => 'required|date',
        'physically_handicapped' => 'required',
        'category' => 'required|in:General,ST,SC,OBC',
        'mobile' => 'required|digits:10',
        'email' => 'required|email',
        'bed_university' => 'required|string',
        'bed_subject' => 'required|string',
        'bed_year' => 'required|digits:4',
        'bed_marks' => 'required|numeric|min:60',
        'bed_division' => 'required|string',
        'bed_eligibility' => 'required|string',
    ]);
//DD($request);
    // Age logic
    $age = \Carbon\Carbon::parse($request->dob)->age;
    $gender = $request->gender;
    $ph = $request->physically_handicapped;
    $cat = $request->category;

    $maxAge = 40;
    if ($cat == 'General' && $ph) $maxAge = 45;
    if ($cat == 'ST') $maxAge = $gender == 'Female' ? 45 : 43;
    if ($cat == 'SC') $maxAge = $gender == 'Female' ? 48 : 45;
    if ($cat == 'OBC') $maxAge = $gender == 'Female' ? 50 : 47;

    if ($age < 25 || $age > $maxAge) {
        return back()->withErrors(['dob' => "Invalid age: $age years. Allowed: 25 - $maxAge."]);
    }

    // Roll Number Generator
    $prefix = match ($request->subject) {
        'English' => 'CED/TENG',
        'Maths' => 'CED/TMTS',
        'Hindi' => 'CED/THIN',
        'Agriculture' => 'CED/TAGR',
    };
    $rollNumber = $prefix . '/2025/6' . rand(1000, 9999);

    $application = new Application($validated);
    $application->roll_number = $rollNumber;

    if ($request->hasFile('payment_receipt')) {
        $application->payment_receipt = $request->file('payment_receipt')->store('receipts');
    }

    if ($request->hasFile('caste_certificate')) {
        $application->caste_certificate = $request->file('caste_certificate')->store('certificates');
    }

    $application->save();

    // at end of controller after saving:
return redirect()->route('applications_form_show', $application->id)->with('success', 'Application submitted successfully.');

} 
      

 
public function applications_form_show($id)
{
    $application = Application::findOrFail($id);
    return view('applications_form_show', compact('application'));
}

public function applications_form_download(Request $request)
{
    $request->validate([
        'roll_number' => 'required|string',
    ]);

    $application = Application::where('roll_number', $request->roll_number)->first();

    if (!$application) {
        return redirect()->back()->with('error', 'No application found for this Roll Number.');
    }

    return view('applications_form_show', compact('application'));
}

}
