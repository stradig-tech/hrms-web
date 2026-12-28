<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function editBranding(): View
    {
        $hasCustomLogo = Setting::hasCustomLogo();
        $brandLogo = Setting::brandLogoUrl();

        return view('admin.settings.branding', compact('hasCustomLogo', 'brandLogo'));
    }

    public function updateLogo(Request $request): RedirectResponse
    {
        $request->validate([
            'logo' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ], [
            'logo.required' => 'Please choose a logo image to upload.',
            'logo.image' => 'The uploaded file must be a valid image.',
            'logo.mimes' => 'Allowed logo formats are PNG, JPG, JPEG, and WEBP.',
            'logo.max' => 'The logo image must not exceed 2 MB.',
        ]);

        $oldPath = Setting::getValue(Setting::SITE_LOGO_KEY);
        $newPath = $request->file('logo')->store('branding', 'public');

        Setting::setValue(Setting::SITE_LOGO_KEY, $newPath);

        if ($oldPath && $oldPath !== $newPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        return redirect()
            ->route('admin.settings.branding')
            ->with('success', 'Brand logo updated successfully across the landing page, login screen, and all portals.');
    }

    public function resetLogo(): RedirectResponse
    {
        $oldPath = Setting::getValue(Setting::SITE_LOGO_KEY);

        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        Setting::setValue(Setting::SITE_LOGO_KEY, null);

        return redirect()
            ->route('admin.settings.branding')
            ->with('success', 'Brand logo reset to the default logo.');
    }
}
