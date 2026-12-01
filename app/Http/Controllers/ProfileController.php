<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function __invoke()
    {
        return view('profile', [
            'pageTitle' => 'My Profile',
            'user' => Auth::user(),
        ]);
    }
}
