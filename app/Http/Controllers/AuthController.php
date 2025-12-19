<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

     public function loginAdmin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid email or password');
        }

        session([
            'admin_id' => $user->id,
            'admin_name' => $user->name
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
    // public function loginAdmin(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required'
    //     ]);

    //     if (Auth::attempt($request->only('email', 'password'))) {

    //         // 🔴 IMPORTANT
    //         $request->session()->regenerate();

    //         return redirect()->intended(route('admin.dashboard'));
    //     }

    //     return back()->withErrors([
    //         'email' => 'Invalid email or password',
    //     ]);
    // }

    public function createUser(Request $request)
    {
        $email = "super@gmail.com";
        $pass = "123456";

        $user = User::create([
            'name' => 'superadmin',
            'email' => $email,
            'password' => Hash::make($pass), // 🔐 bcrypt
        ]);

        return redirect()->back()->with('success', 'User created successfully');
    }

}
