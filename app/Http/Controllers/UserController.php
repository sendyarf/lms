<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Menampilkan dashboard user.
     */
    public function dashboard()
    {
        return view('user.dashboard');
    }
}