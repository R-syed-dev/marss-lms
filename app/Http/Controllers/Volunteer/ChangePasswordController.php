<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class ChangePasswordController extends Controller
{
    /**
     * Show the form to change password.
     */
    public function showChangeForm(): View
    {
        return view('dashboard.change-password');
    }

    /**
     * Change the user's password.
     */
    public function change(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed', PasswordRule::defaults()],
        ]);

        $user = auth()->user();

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route(auth()->user()->hasRole('Admin') ? 'admin.password.change' : 'volunteer.password.change')->with('success', 'Password updated successfully.');
    }
}
