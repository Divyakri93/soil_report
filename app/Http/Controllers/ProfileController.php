<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        return view('profile.show', ['user' => Auth::user()]);
    }

    public function update(ProfileRequest $request)
    {
        $user = Auth::user();
        $data = $request->validated();

        $updateData = [
            'name'     => $data['name'],
            'phone'    => $data['phone'] ?? $user->phone,
            'location' => $data['location'] ?? $user->location,
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) {
                Storage::disk('public')->delete('avatars/' . $user->profile_photo);
            }
            $filename = uniqid() . '.' . $request->file('profile_photo')->getClientOriginalExtension();
            $request->file('profile_photo')->storeAs('avatars', $filename, 'public');
            $updateData['profile_photo'] = $filename;
        }

        $user->update($updateData);

        return back()->with('success', 'Profile updated successfully!');
    }
}
