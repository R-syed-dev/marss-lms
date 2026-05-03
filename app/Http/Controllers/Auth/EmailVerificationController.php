<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationController extends Controller
{
    /**
     * Display the email verification notice.
     */
    public function notice(Request $request): View
    {
        return view('auth.verify', [
            'message' => $request->session()->get('message'),
            'registered' => $request->session()->get('registered', false),
        ]);
    }
}
