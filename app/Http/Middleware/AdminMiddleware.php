<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.panelLogin')->with('error', 'Please sign in to access the Shop Admin Panel.');
        }

        $admin = Auth::guard('admin')->user();
        if (isset($admin->admin_status) && (int) $admin->admin_status !== 0) {
            Auth::guard('admin')->logout();
            return redirect()->route('admin.panelLogin')->with('error', 'Your admin account is inactive.');
        }

        return $next($request);
    }
}
