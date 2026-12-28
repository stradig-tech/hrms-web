<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\HrAdmin;
use App\Models\Tl;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    private function getAuthUser()
    {
        if (auth('Hr')->check()) return auth('Hr')->user();
        if (auth('tl')->check()) return auth('tl')->user();
        if (auth('employee')->check()) return auth('employee')->user();
        return Auth::guard('web')->user();
    }

    private function getView(string $view): string
    {
        if (auth('Hr')->check()) return 'hr.' . $view;
        if (auth('tl')->check()) return 'team_lead.' . $view;
        if (auth('employee')->check()) return 'employee.' . $view;
        return 'admin.' . $view;
    }

    private function getRoute(string $route): string
    {
        if (auth('Hr')->check()) return 'hr_admin.' . $route;
        if (auth('tl')->check()) return 'team_lead.' . $route;
        if (auth('employee')->check()) return 'employee.' . $route;
        return 'admin.' . $route;
    }

    private function getTable(): string
    {
        if (auth('Hr')->check()) return 'hr_admins';
        if (auth('tl')->check()) return 'team_leads';
        if (auth('employee')->check()) return 'employees';
        return 'users';
    }

    private function persistProfile($admin, array $data): void
    {
        $admin->fill($data);
        $admin->save();

        if (auth('tl')->check() && $admin->employee_id) {
            Employee::where('id', $admin->employee_id)->update($data);
        }
    }

    public function profile()
    {
        $admin = $this->getAuthUser();
        return view($this->getView('profile.profile'), compact('admin'));
    }

    public function edit()
    {
        $admin = $this->getAuthUser();
        return view($this->getView('profile.edit'), compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = $this->getAuthUser();
        $table = $this->getTable();

        $rules = [
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|unique:' . $table . ',email,' . $admin->id,
            'password'        => 'nullable|string|min:8|confirmed',
            'profile_picture' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'remove_photo'    => 'nullable|boolean',
        ];

        if (auth('tl')->check() && $admin->employee_id) {
            $rules['email'] .= '|unique:employees,email,' . $admin->employee_id;
        }

        $validated = $request->validate($rules, [
            'profile_picture.image' => 'The profile picture must be a valid image.',
            'profile_picture.mimes' => 'Allowed photo formats are PNG, JPG, JPEG, and WEBP.',
            'profile_picture.max'   => 'The profile picture must not exceed 2 MB.',
        ]);

        unset($validated['remove_photo']);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $oldPhoto = $admin->profile_picture ?? null;

        if ($request->hasFile('profile_picture')) {
            $validated['profile_picture'] = $request->file('profile_picture')->store('profile_pictures', 'public');
            if ($oldPhoto && Storage::disk('public')->exists($oldPhoto)) {
                Storage::disk('public')->delete($oldPhoto);
            }
        } elseif ($request->boolean('remove_photo')) {
            $validated['profile_picture'] = null;
            if ($oldPhoto && Storage::disk('public')->exists($oldPhoto)) {
                Storage::disk('public')->delete($oldPhoto);
            }
        } else {
            unset($validated['profile_picture']);
        }

        $this->persistProfile($admin, $validated);

        return redirect()->route($this->getRoute('profile'))->with('success', 'Profile updated successfully.');
    }

    public function updatePhoto(Request $request)
    {
        $admin = $this->getAuthUser();

        $request->validate([
            'profile_picture' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
        ], [
            'profile_picture.required' => 'Please select a profile image to upload.',
            'profile_picture.image'    => 'The profile picture must be a valid image.',
            'profile_picture.mimes'    => 'Allowed photo formats are PNG, JPG, JPEG, and WEBP.',
            'profile_picture.max'      => 'The profile picture must not exceed 2 MB.',
        ]);

        $oldPhoto = $admin->profile_picture ?? null;
        $newPhoto = $request->file('profile_picture')->store('profile_pictures', 'public');

        $this->persistProfile($admin, ['profile_picture' => $newPhoto]);

        if ($oldPhoto && $oldPhoto !== $newPhoto && Storage::disk('public')->exists($oldPhoto)) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route($this->getRoute('profile'))->with('success', 'Profile photo updated successfully.');
    }

    public function removePhoto()
    {
        $admin = $this->getAuthUser();
        $oldPhoto = $admin->profile_picture ?? null;

        if ($oldPhoto && Storage::disk('public')->exists($oldPhoto)) {
            Storage::disk('public')->delete($oldPhoto);
        }

        $this->persistProfile($admin, ['profile_picture' => null]);

        return redirect()->route($this->getRoute('profile'))->with('success', 'Profile photo removed.');
    }
}
