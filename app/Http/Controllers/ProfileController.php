<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Show the profile editing form for the authenticated user.
     */
    public function edit()
    {
        $user = Auth::user();
        $user->load('page');
        return view('profile.edit', compact('user'));
    }

    /**
     * Update the authenticated user's profile.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $user->load('page');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id, 'alpha_dash'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],

            // Profile info (stored in Page->info JSON)
            'bio' => ['nullable', 'string', 'max:2000'],
            'slogan' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'social' => ['nullable', 'array'],
            'social.*' => ['nullable', 'string', 'max:255'],

            // Avatar upload
            'avatar' => ['nullable', 'image', 'max:2048', 'dimensions:min_width=100,min_height=100,max_width=2000,max_height=2000'],
        ]);

        // Update user basic info
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => $validated['username'],
        ]);

        if ($validated['password']) {
            $user->update(['password' => \Illuminate\Support\Facades\Hash::make($validated['password'])]);
        }

        // Update or create user's page with profile info
        $page = $user->page ?? Page::create(['user_id' => $user->id, 'page_visibility' => true]);

        $currentInfo = $page->info ?? [];

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if (!empty($currentInfo['avatar']) && Storage::disk('public')->exists($currentInfo['avatar'])) {
                Storage::disk('public')->delete($currentInfo['avatar']);
            }

            // Store new avatar
            $avatarPath = $request->file('avatar')->store('avatars/' . $user->id, 'public');
            $currentInfo['avatar'] = $avatarPath;
        }

        // Update profile info
        $currentInfo['bio'] = $validated['bio'] ?? ($currentInfo['bio'] ?? '');
        $currentInfo['slogan'] = $validated['slogan'] ?? ($currentInfo['slogan'] ?? '');
        $currentInfo['location'] = $validated['location'] ?? ($currentInfo['location'] ?? '');
        $currentInfo['website'] = $validated['website'] ?? ($currentInfo['website'] ?? '');

        // Handle social links
        if (!empty($validated['social'])) {
            $currentInfo['social'] = array_filter($validated['social'], fn($v) => !empty($v));
        } elseif (!isset($validated['social'])) {
            // Keep existing if not provided
        } else {
            $currentInfo['social'] = [];
        }

        $page->update(['info' => $currentInfo]);

        return redirect()->route('profile.edit')
            ->with('success', 'Профиль успешно обновлён!');
    }

    /**
     * Remove the avatar.
     */
    public function removeAvatar()
    {
        $user = Auth::user();
        $user->load('page');

        if ($user->page && !empty($user->page->info['avatar'])) {
            if (Storage::disk('public')->exists($user->page->info['avatar'])) {
                Storage::disk('public')->delete($user->page->info['avatar']);
            }

            $info = $user->page->info;
            unset($info['avatar']);
            $user->page->update(['info' => $info]);
        }

        return back()->with('success', 'Аватар удалён!');
    }
}
