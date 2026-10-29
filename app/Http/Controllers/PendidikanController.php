<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PendidikanController extends Controller
{
    public function index()
    {
        // Change 'pages.pendidikan' to whatever your actual blade file is named
        return view('pages.pendidikan');
    }
}
