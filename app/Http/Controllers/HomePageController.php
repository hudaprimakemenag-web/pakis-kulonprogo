<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomePageController extends Controller
{
    public function index(Request $request)
    {
        // You can add logic here to handle the request, such as fetching data
        // from a model or service to pass to the view.

        // For now, we will just return a simple view.
        return view('homePage.index');
    }
}
