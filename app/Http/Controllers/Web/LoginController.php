<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Redirect;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function loginPage()
    {
        return view('login');
    }

    public function adminLogin(Request $request)
    {

        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string'
        ]);
        $email = $request->input('email');
        $password = $request->input('password');

        $admin = Admin::where('email', $email)->where('status', '1')->first();

        if ($admin) {
            // Check if the provided password matches the stored password hash
            if (Hash::check($password, $admin->password)) {
                // Authenticate the admin user
                Auth::guard('admin')->login($admin);
                // dd(Auth::guard('admin')->check());
                // Redirect to the admin dashboard with a success message
                return redirect()->route('admin.dashboard')->with('success', 'Login Successful');
            } else {
                // Redirect back with an error message for incorrect password
                return redirect()->back()->with('error', 'Incorrect Password');
            }
        } else {
            // Redirect back with an error message for invalid email or inactive admin
            return redirect()->back()->with('error', 'Invalid Email or Password');
        }
    }


    public function getLogout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.dashboard');
    }
}
