<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomePageController extends Controller
{
    public function index(Request $request)
    {
        // You can add logic here to handle the request, such as fetching data
        // from a model or service to pass to the view.

        // For now, we will just return a simple view.
        return view('homePage.index');
    }

    public function getSekolah(Request $request)
    {
        // Logic to fetch and return sekolah data
        // This could involve querying a model or an external API
        $data = DB::table('temp')->get();

        // For now, we will return a simple JSON response.
        return response()->json([
            'message' => 'Sekolah data fetched successfully',
            'data' => $data, // Assuming $data contains the sekolah data
            // 'data' => $sekolahData, // Uncomment and replace with actual data
        ]);
    }

    public function login(Request $request)
    {
        dd($request->all());
        // Logic to handle user login
        // This could involve validating credentials and authenticating the user

        $credentials = $request->only('email', 'password');

        if (auth()->attempt($credentials)) {
            // Authentication passed, redirect to intended page
            return redirect()->intended('dashboard');
        }

        // Authentication failed, redirect back with an error message
        return redirect()->back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }
}
