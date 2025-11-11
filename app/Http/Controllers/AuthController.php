<?php

namespace App\Http\Controllers;

use App\Mail\OtpVerify;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function register()
    {
        return view("auth.register");
    }
    public function register_store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);
        $to = $request->email;
        $name = $request->name;
        $subject = "Your Otp";
        $otp = rand(1000, 9999);
        try {
            Admin::create([
                'name' => $request->name,
                'email' => $request->email,
                'otp' => $otp,
                'register_status' => '0',
                'otp_start_at' => now(),
                'otp_expires_at' => now()->addMinutes(5),
                'password' => Hash::make($request->password),
            ]);
            Mail::to($to)->send(new OtpVerify($subject, $otp, $name));
            $request->session()->put('register_admin_name', $request->name);
            $request->session()->put('register_email', $request->email);
            return redirect()->route('register.otp_verify_screen')->with('success', 'OTP sent successfully, check your mailbox.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'OTP not sent, please check email and try again.');
        }
    }
    public function register_resend_otp(Request $request)
    {
        $otp = rand(1000, 9999);
        $to = Session::get('register_email');
        $subject = "Your OTP";
        $name = Session::get("register_admin_name");
        $admin = Admin::where('email', $to)->first();
        if ($admin) {
            Mail::send('mail_pages.otp_mail', ['otp' => $otp, 'email' => $to, 'name' => $name], function ($message) use ($to, $subject, $name) {
                $message->to($to)->subject($subject);
            });
            $admin->update([
                'otp' => $otp,
                'otp_start_at' => now(),
                'otp_expires_at' => now()->addMinutes(5),
            ]);
            return redirect()->back()->with('success', 'OTP resent successfully!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Please try again.');
        }
    }
    public function register_otp_verify_screen(Request $request)
    {
        $email = $request->session()->get('register_email');
        return view("auth.otp_verify", compact("email"));
    }

    public function register_otp_verify(Request $request)
    {
        $admin = Admin::where('otp', $request->otp)
            ->where('email', $request->email)
            ->first();
        if (!$admin) {
            return redirect()->back()->with('error', 'Invalid OTP.');
        }
        if (now()->greaterThan($admin->otp_expires_at)) {
            return redirect()->back()->with('error', 'OTP has expired. Please register again.');
        }
        $to = 'hardeepsingh.digirus@gmail.com';
        Mail::send('mail_pages.new_admin_mail', ['admin' => $admin], function ($message) use ($to) {
            $message->to($to)->subject('New Admin Registered');
        });
        $admin->update([
            'otp' => null,
            'register_status' => '1',
            'otp_start_at' => null,
            'otp_expires_at' => null,
        ]);
        return redirect()->route('login')->with('success', 'Registered successfully.');
    }

    public function login(Request $request)
    {
        return view('auth.login');
    }
    public function login_authenticate(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        $admin = Admin::where('email', $request->email)
            ->where('register_status', 1)
            ->first();
        if ($admin && Hash::check($request->password, $admin->password)) {
            $request->session()->put('admin_id', $admin->id);
            $request->session()->put('admin_name', $admin->name);
            $request->session()->put('admin_email', $admin->email);
            return redirect()->route('dashboard')->with('success', 'Login successfully');
        } else {
            return redirect()->route('login')->with('error', 'Invalid credentials or inactive account.');
        }
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Logout Successfully');
    }
}
