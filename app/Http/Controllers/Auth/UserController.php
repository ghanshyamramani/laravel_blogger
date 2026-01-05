<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Models\User;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function signup()
    {
        return view('auth.signup');
    }

    public function signupPost(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:50',
            'email'    => 'required|email',
            'password' => 'required|string|min:6|max:20',
        ]);

        $existingUser = User::where('email', $request->email)->first();

        if ($existingUser) {
            if (is_null($existingUser->email_verified_at)) {
                return redirect()->route('auth.verify', ['id' => $existingUser->id])
                                ->with('warning', 'Your account already exists but is not verified. Please verify your email.');
            }

            return redirect()->route('auth.login')
                            ->with('info', 'Your account is already verified. Please login.');
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('auth.verify', ['id' => $user->id])
                        ->with('success', 'Account created successfully! Please verify your email.');
    }

    public function verify(Request $request)
    {
        $user = User::findOrFail($request->id);

        return view('auth.verify', compact('user'));
    }

    public function verifyConfirm(Request $request)
    {
        $user = User::findOrFail($request->id);

        $user->email_verified_at = now();
        $user->save();

        return redirect()->route('auth.login')
                        ->with('success', 'Account verified successfully! Please login now.');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function loginPost(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:6|max:20',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if (is_null($user->email_verified_at)) {
                return redirect()->route('auth.login')
                                ->with('error', 'You must verify your email before logging in.');
            }

            return redirect()->route('pages.home');
        }
        
        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ]);
    }

    public function home()
    {
        return view('pages.home');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('auth.login');
    }
   
}
