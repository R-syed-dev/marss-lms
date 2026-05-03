<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Show the user's profile (read-only view).
     */
    public function show(): View
    {
        $user = auth()->user();
        $user->load('volunteerProfile');
        return view('dashboard.profile', compact('user'));
    }

    /**
     * Show the form to edit profile.
     */
    public function edit(): View
    {
        $user = auth()->user();
        $user->load('volunteerProfile');
        return view('dashboard.profile-edit', compact('user'));
    }

    /**
     * Update the user's profile.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $user->load('volunteerProfile');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'mobile' => ['nullable', 'string', 'max:20'],
            'profile_picture' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ];
        $request->validate($rules);

        $user->update($request->only('name', 'email', 'mobile'));

        $profileData = array_merge(
            $request->only('address', 'date_of_birth', 'emergency_contact', 'skills', 'bio'),
            ['user_id' => $user->id]
        );

        if ($request->hasFile('profile_picture')) {
            if ($user->volunteerProfile?->avatar) {
                Storage::disk('public')->delete($user->volunteerProfile->avatar);
            }
            $path = $request->file('profile_picture')->store('profile_images', 'public');
            $profileData['avatar'] = $path;
        }

        $user->volunteerProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $profileData
        );

        return redirect()->route(auth()->user()->hasRole('Admin') ? 'admin.profile.edit' : 'volunteer.profile.edit')->with('success', 'Profile updated successfully.');
    }
}
