<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //
    public function showLoginForm()
    {
        if (Auth::check()) {
            // User is already logged in, redirect to dashboard
            return redirect()->route('dashboard.index');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Logic to handle user login
        // This could involve validating credentials and authenticating the user

        $credentials = $request->only("nip", "password");

        if (auth()->attempt($credentials)) {
            $request->session()->regenerate();
            return response()->json([
                "status" => true,
                "message" => "Berhasil Login",
                "redirect" => route("dashboard.index"),
            ]);
            // Authentication passed, redirect to intended page
        }

        return response()->json([
            "status" => false,
            "message" => "Username atau Password salah",
        ]);;

        // Authentication failed, redirect back with an error message

    }

    public function logout(Request $request)
    {
        Auth::logout(); // hapus session login

        $request->session()->invalidate();       // hapus semua session
        $request->session()->regenerateToken();

        return redirect()->route("auth.showLoginForm");
    }
}
