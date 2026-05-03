<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VerifyEmailController extends Controller
{
    /**
     * Mark the user's email address as verified via the signed link.
     * Works for unauthenticated users (e.g. after registration).
     */
    public function __invoke(Request $request, string $id, string $hash): RedirectResponse
    {
        $user = User::findOrFail((int) $id);

        if (! hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            abort(403, 'Invalid verification link.');
        }

        if ($user->email_verified_at !== null) {
            return redirect()->route('login')
                ->with('status', 'Your email is already verified. You can log in.');
        }

        $user->forceFill(['email_verified_at' => now()])->save();
        event(new Verified($user));

        return redirect()->route('login')
            ->with('status', 'Your email has been verified. You can now log in.');
    }
}
