<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        return view('login'); // your file: resources/views/login.blade.php
    }

    // Handle login POST
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (! $admin) {
            return back()->withErrors(['email' => 'Email not found'])->withInput();
        }

        if (! Hash::check($request->password, $admin->password)) {
            return back()->withErrors(['password' => 'Invalid password'])->withInput();
        }

        // Generate OTP
        $otp = rand(100000, 999999);

        // Store OTP temporarily (DB)
        $admin->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(5),
        ]);

        // Send OTP
        $this->sendOtpMail($admin, $otp);

        // ✅ Encrypt admin id
        $encryptedId = Crypt::encryptString($admin->id);

        // DO NOT SET SESSION YET

        return redirect()->route('otp.page', $encryptedId);

    }

    private function sendOtpMail($admin, $otp)
    {
        if (empty($admin->email)) return;

        Mail::send('pages.emails', [
            'otp' => $otp,
            'name' => $admin->name
        ], function ($mail) use ($admin) {
            $mail->to($admin->email)
                ->subject('Login OTP Verification');
        });
    }

    public function otpPage($id)
    {
        try {
            $adminId = Crypt::decryptString($id);
        } catch (\Exception $e) {
            abort(403, 'Invalid OTP link');
        }

        return view('otp', compact('id'));
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
            'id'  => 'required'
        ]);

        try {
            $adminId = Crypt::decryptString($request->id);
        } catch (\Exception $e) {
            return back()->withErrors(['otp' => 'Invalid session']);
        }

        $admin = Admin::find($adminId);

        if (! $admin) {
            return back()->withErrors(['otp' => 'Invalid user']);
        }

        if (
            $admin->otp !== $request->otp ||
            now()->gt($admin->otp_expires_at)
        ) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP']);
        }

        // ✅ OTP verified — clear OTP
        $admin->update([
            'otp' => null,
            'otp_expires_at' => null
        ]);

        // ✅ SET SESSION NOW
        Session::put('adminId', $admin->id);
        Session::put('adminName', $admin->name ?? $admin->email);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function dashboard()
    {
        $adminId = Session::get('adminId');

        if (! $adminId) {
            return redirect()->route('login.form')->withErrors(['Please login first.']);
        }

        // $admin = Admin::find($adminId);
        $admin = [];

        return view('pages.dashboard', compact('admin')); // or 'admin.dashboard' if that's your view path
    }

    public function company_register()
    {
        $adminId = Session::get('adminId');
        // echo $adminId;
        // exit;
        if (! $adminId) {
            return redirect()->route('login.form')->withErrors(['Please login first.']);
        }

        // $admin = Admin::find($adminId);
        $admin = [];

        return view('pages.company_register', compact('admin')); // or 'admin.dashboard' if that's your view path
    }


    // Logout
    public function logout(Request $request)
    {
        // use the same keys we wrote on login
        Session::forget(['adminId', 'admin_name']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.form')->with('status', 'Logged out successfully.');
    }
}
