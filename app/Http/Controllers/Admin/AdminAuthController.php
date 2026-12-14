<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboardPanel');
        }

        return view('panels.adminPanel.panelLogin');
    }

    public function loginSubmit(Request $request)
    {
        $credential = trim((string) ($request->input('adminCredentials') ?: $request->input('admin_email', '')));
        $password   = (string) ($request->input('adminPassword') ?: $request->input('admin_password', ''));

        if ($credential === '' || $password === '') {
            return redirect()->back()->with('error', 'Email/Phone and password are required.')->withInput();
        }

        $admin = Admin::where(function ($q) use ($credential) {
            $q->where('admin_email', $credential)
              ->orWhere('admin_phone', $credential);
        })->where('admin_status', 0)->first();

        if (! $admin) {
            return redirect()->back()->with('error', 'Invalid credentials or inactive admin account.')->withInput();
        }

        $stored = (string) $admin->admin_password;
        $valid  = (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$2a$') || str_starts_with($stored, '$argon'))
            ? Hash::check($password, $stored)
            : hash_equals($stored, $password);

        if (! $valid) {
            return redirect()->back()->with('error', 'Invalid email or password.')->withInput();
        }

        Auth::guard('admin')->login($admin);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboardPanel')->with('success', 'Welcome to ViLab Shop Admin Panel.');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.panelLogin')->with('success', 'Logged out successfully.');
    }

    public function sendOtp(Request $request)
    {
        $email = trim((string) ($request->input('email') ?: $request->input('adminEmail', '')));
        if ($email === '') {
            return response()->json(['status' => 'error', 'message' => 'Email is required.'], 422);
        }

        $admin = Admin::where('admin_email', $email)->first();
        if (! $admin) {
            return response()->json(['status' => 'error', 'message' => 'Admin email not found.'], 404);
        }

        $otp = (string) random_int(100000, 999999);
        $admin->update(['admin_otp' => $otp]);

        return response()->json([
            'status'  => 'success',
            'message' => 'OTP generated for verification.',
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $email = trim((string) ($request->input('email') ?: $request->input('adminEmail', '')));
        $otp   = trim((string) $request->input('otp', ''));

        $admin = Admin::where('admin_email', $email)->first();
        if (! $admin || $otp === '' || (string) $admin->admin_otp !== $otp) {
            return response()->json(['status' => 'error', 'message' => 'Invalid OTP.'], 422);
        }

        return response()->json(['status' => 'success', 'message' => 'OTP verified successfully.']);
    }

    public function updatePassword(Request $request)
    {
        $email    = trim((string) ($request->input('email') ?: $request->input('adminEmail', '')));
        $password = (string) ($request->input('password') ?: $request->input('new_password', ''));

        if ($email === '' || strlen($password) < 6) {
            return response()->json(['status' => 'error', 'message' => 'Valid email and password (min 6 chars) required.'], 422);
        }

        $admin = Admin::where('admin_email', $email)->first();
        if (! $admin) {
            return response()->json(['status' => 'error', 'message' => 'Admin account not found.'], 404);
        }

        $admin->update([
            'admin_password' => Hash::make($password),
            'admin_otp'      => null,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Password updated successfully.']);
    }
}
