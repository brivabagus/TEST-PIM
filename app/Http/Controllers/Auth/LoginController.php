<?php

namespace App\Http\Controllers\Auth;

use Auth;
use Session;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /** Show the login page */
    public function login()
    {
        return view('auth.login');
    }

    /** Authenticate the user */
    public function authenticate(Request $request)
    {
        $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        try {
            if (Auth::attempt($request->only('email', 'password'))) {
                $user = Auth::user();
                $todayDate = Carbon::now()->toDayDateTimeString();

                // Store user information in session
                Session::put([
                    'name'         => $user->name,
                    'email'        => $user->email,
                ]);

                // Update last login
                $user->update(['last_login' => $todayDate]);

                Toastr::success('Login successful :)', 'Success');
                return redirect()->intended('/home');
            } else {
                Toastr::error('Error: Wrong username or password :)', 'Error');
                return redirect('login');
            }
        } catch (\Exception $e) {
            \Log::error($e);
            Toastr::error('An error occurred during login :)', 'Error');
            return redirect()->back();
        }
    }

    /** Show logout page */
    public function logoutPage()
    {
        return view('auth.logout');
    }

    /** Logout and forget session */
    public function logout(Request $request)
    {
        $request->session()->flush();
        Auth::logout();

        Toastr::success('Logout successful :)', 'Success');
        return redirect('logout/page');
    }


}
