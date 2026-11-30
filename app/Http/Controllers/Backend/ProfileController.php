<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the resource.
     */
    public function show(Request $request): View
    {
        $user = $request->user();

        return view('backend.profile.show', compact('user'));
    }

    /**
     * Update the resource in storage.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($request->input('_form') === 'update-password') {
            $data = $request->validate([
                'current_password' => ['required', 'current_password'],
                'password' => ['required', 'string', 'confirmed', Password::defaults()],
            ]);

            $data['password'] = Hash::make($data['password']);

            $message = __('Profile password updated successfully!');
        } else {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id . ',id'],
            ]);

            $message = __('Profile updated successfully!');
        }

        $user->update($data);

        return redirect()->route('backend.profile.show')
            ->withSuccess($message);
    }

    /**
     * Remove the resource from storage.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->user()->forceDelete();

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
