<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Log;


class AuthenticatedSessionController extends Controller
{
    /**
     * Show the login view.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle login submission.
     */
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

  public function store(LoginRequest $request)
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

    // Logout user
    Auth::guard('web')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Check if user was vendor
    if ($request->user() && $request->user()->type === 'vendor') {
        return redirect()->route('vendor.index'); // or ->to('/vendor/index')
    }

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
}
