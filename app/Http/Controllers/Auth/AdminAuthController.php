<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminRegistrationRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminAuthController extends Controller
{
    private const ALL_GUARDS = ['web', 'Hr', 'tl', 'employee'];

    public function registrationForm()
    {
        if (! $this->publicSignupAllowed()) {
            return redirect()->route('admin.login')
                ->with('error', 'Public registration is disabled. Please contact your Super Admin for an account.');
        }

        return view('admin.auth.registration');
    }

    public function registration(AdminRegistrationRequest $request)
    {
        if (! $this->publicSignupAllowed()) {
            abort(403, 'Public registration is disabled.');
        }

        $user = User::create([
            'name'         => $request->name,
            'position'     => $request->position,
            'company_name' => $request->company_name,
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
            'role'         => 'super_admin',
        ]);

        if (Role::where('name', 'Admin')->where('guard_name', 'web')->exists()) {
            $user->assignRole('Admin');
        }

        return redirect()->route('admin.login')->with('success', 'Account created successfully. Please sign in.');
    }

    private function publicSignupAllowed(): bool
    {
        return (bool) config('hrm.allow_public_signup', false) || User::count() === 0;
    }

    public function loginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Clear any pre-existing guard session so two roles are never active simultaneously
        $this->logoutOtherGuards();

        // 1. Super Admin
        if (Auth::guard('web')->attempt($credentials)) {
            $user = Auth::guard('web')->user();
            if (in_array($user->role, ['admin', 'super_admin'], true)) {
                $request->session()->regenerate();
                return redirect()->route('admin.dashboard');
            }
            Auth::guard('web')->logout();
        }

        // 2. HR Admin
        if (Auth::guard('Hr')->attempt($credentials)) {
            $hr = Auth::guard('Hr')->user();
            if ($hr->role === 'hr_admin') {
                $request->session()->regenerate();
                return redirect()->route('hr_admin.dashboard');
            }
            Auth::guard('Hr')->logout();
        }

        // 3. Team Lead
        if (Auth::guard('tl')->attempt($credentials)) {
            $tl = Auth::guard('tl')->user();
            if ($tl->role === 'team_lead') {
                if ($tl->employee && ($tl->employee->status ?? 'active') !== 'active') {
                    Auth::guard('tl')->logout();
                    return back()->with('error', 'Your account is pending approval or inactive.')->withInput($request->only('email'));
                }
                $request->session()->regenerate();
                return redirect()->route('team_lead.dashboard');
            }
            Auth::guard('tl')->logout();
        }

        // 4. Employee
        if (Auth::guard('employee')->attempt($credentials)) {
            $employee = Auth::guard('employee')->user();
            if ($employee->role === 'employee') {
                if (($employee->status ?? 'active') !== 'active') {
                    Auth::guard('employee')->logout();
                    return back()->with('error', 'Your account is pending approval or inactive.')->withInput($request->only('email'));
                }
                $request->session()->regenerate();
                return redirect()->route('employee.dashboard');
            }
            Auth::guard('employee')->logout();
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ])->withInput($request->only('email'));
    }

    public function profile()
    {
        return view('admin.profile.profile');
    }

    public function edit()
    {
        $admin = Auth::guard('web')->user();

        return view('admin.profile.edit', compact('admin'));
    }

    public function update(Request $request)
    {
        /** @var User $admin */
        $admin = Auth::guard('web')->user();

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $admin->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $admin->update($validated);

        return redirect()->route('admin.profile')->with('success', 'Profile updated successfully.');
    }

    public function logout(Request $request)
    {
        $this->logoutOtherGuards();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    private function logoutOtherGuards(?string $except = null): void
    {
        foreach (self::ALL_GUARDS as $guard) {
            if ($guard !== $except && Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }
    }
}
