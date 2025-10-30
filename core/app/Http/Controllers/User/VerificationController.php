<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VerificationController extends Controller
{
    /**
     * Display the verification message.
     *
     * @return \Illuminate\View\View
     */
    public function showVerificationMessage()
{
    // Example: Check if the user is verified
    if (auth()->user() && auth()->user()->is_verified) {
        return redirect()->route('home'); // Redirect to home if already verified
    }

    return view('verify');
}
}