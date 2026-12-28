@extends('layouts.app')

@section('title', 'Sign In')

@push('styles')
<style>
    :root {
        --brand-primary: #FF5E2B;
        --brand-hover: #E04B1A;
        --brand-soft: #FFF1EC;
        --brand-dark: #D94314;
        --text-dark: #1A1A1A;
        --text-muted: #6E6A65;
        --border-color: #E5E2DD;
        --input-bg: #FAFAF8;
        --font-sans: 'Plus Jakarta Sans', sans-serif;
    }

    * {
        box-sizing: border-box;
    }

    html, body {
        height: 100%;
        margin: 0;
        padding: 0;
        font-family: var(--font-sans);
        color: var(--text-dark);
        background: #FFFFFF;
        -webkit-font-smoothing: antialiased;
    }

    .auth-shell {
        display: flex;
        min-height: 100vh;
        width: 100%;
        background: #FFFFFF;
        overflow-x: hidden;
    }

    /* ── Left Column: Form ── */
    .auth-form-pane {
        position: relative;
        z-index: 2;
        flex: 1 1 60%;
        min-width: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 28px 48px 20px;
        background: #FFFFFF;
    }

    .auth-form-center {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        width: 100%;
    }

    .auth-card {
        width: 100%;
        max-width: 400px;
    }

    .auth-brand-wrap {
        display: flex;
        justify-content: center;
        margin-bottom: 18px;
    }

    .auth-brand-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 24px;
        border-radius: 14px;
        background: #FFFFFF;
        border: 1px solid #F0EEEA;
        box-shadow: 0 8px 24px rgba(26, 26, 26, 0.05);
    }

    .auth-brand-pill img {
        height: 40px;
        width: auto;
        max-width: 170px;
        object-fit: contain;
        display: block;
    }

    .auth-title {
        font-size: 1.55rem;
        font-weight: 700;
        letter-spacing: -0.025em;
        text-align: center;
        color: var(--text-dark);
        margin: 0 0 4px;
    }

    .auth-subtitle {
        font-size: 0.86rem;
        color: var(--text-muted);
        text-align: center;
        margin: 0 0 22px;
    }

    .auth-alert {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 0.82rem;
        line-height: 1.4;
        padding: 9px 12px;
        border-radius: 10px;
        margin-bottom: 14px;
    }

    .auth-alert-danger {
        background: #FEF2F2;
        color: #B91C1C;
        border: 1px solid #FECACA;
    }

    .auth-alert-success {
        background: #ECFDF5;
        color: #047857;
        border: 1px solid #A7F3D0;
    }

    .field-group {
        margin-bottom: 14px;
    }

    .form-label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #3F3B37;
        margin-bottom: 6px;
    }

    .form-label i {
        color: #9A948E;
        font-size: 0.78rem;
    }

    .form-control {
        height: 44px;
        padding: 0 14px;
        font-size: 0.9rem;
        color: var(--text-dark);
        background: var(--input-bg);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .form-control::placeholder {
        color: #ABA59E;
    }

    .form-control:focus {
        background: #FFFFFF;
        border-color: var(--brand-primary);
        box-shadow: 0 0 0 3px rgba(255, 94, 43, 0.12);
        outline: none;
    }

    .form-control.is-invalid {
        border-color: #DC2626;
    }

    .password-wrap {
        position: relative;
    }

    .password-wrap .form-control {
        padding-right: 44px;
    }

    .btn-toggle-pw {
        position: absolute;
        top: 50%;
        right: 6px;
        transform: translateY(-50%);
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        background: transparent;
        color: #8A847E;
        border-radius: 8px;
        cursor: pointer;
        transition: color 0.18s ease, background 0.18s ease;
    }

    .btn-toggle-pw:hover {
        color: var(--brand-primary);
        background: rgba(255, 94, 43, 0.08);
    }

    .invalid-feedback {
        font-size: 0.76rem;
        margin-top: 4px;
    }

    .btn-login {
        width: 100%;
        height: 44px;
        margin-top: 8px;
        border: none;
        border-radius: 999px;
        background: linear-gradient(135deg, #FF6A38 0%, #FF5E2B 55%, #E84B17 100%);
        color: #FFFFFF;
        font-size: 0.92rem;
        font-weight: 600;
        letter-spacing: 0.01em;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        box-shadow: 0 8px 20px rgba(255, 94, 43, 0.28);
        transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
    }

    .btn-login:hover {
        filter: brightness(1.03);
        transform: translateY(-1px);
        box-shadow: 0 12px 24px rgba(255, 94, 43, 0.34);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    /* ── Compact Demo Credentials Grid ── */
    .demo-box {
        margin-top: 18px;
        padding: 12px;
        border-radius: 12px;
        background: #FAF9F7;
        border: 1px solid #ECE9E4;
    }

    .demo-box-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
        font-size: 0.72rem;
        color: var(--text-muted);
    }

    .demo-box-title {
        font-weight: 700;
        color: #3F3B37;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .demo-pass-chip {
        font-size: 0.7rem;
        font-weight: 600;
        color: var(--brand-primary);
        background: var(--brand-soft);
        padding: 2px 8px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .demo-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 6px;
    }

    .demo-chip {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        width: 100%;
        padding: 7px 10px;
        border: 1px solid #E8E4DE;
        border-radius: 8px;
        background: #FFFFFF;
        text-align: left;
        cursor: pointer;
        transition: border-color 0.16s ease, background 0.16s ease, transform 0.16s ease;
    }

    .demo-chip:hover,
    .demo-chip:focus-visible {
        border-color: var(--brand-primary);
        background: #FFF8F5;
        outline: none;
    }

    .demo-chip.is-selected {
        border-color: var(--brand-primary);
        background: var(--brand-soft);
    }

    .demo-chip-role {
        font-size: 0.74rem;
        font-weight: 700;
        color: var(--text-dark);
        line-height: 1.2;
    }

    .demo-chip-email {
        font-size: 0.67rem;
        color: var(--text-muted);
        line-height: 1.25;
        margin-top: 1px;
        width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* ── Left Footer ── */
    .auth-footer {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding-top: 12px;
        font-size: 0.75rem;
        color: #9A948E;
        text-align: center;
    }

    /* ── Right Column: Curved Brand Panel ── */
    .auth-brand-pane {
        position: relative;
        flex: 0 0 42%;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 40px 40px 148px;
        background: linear-gradient(155deg, #FF7847 0%, #FF5E2B 48%, #DE4412 100%);
        color: #FFFFFF;
        overflow: hidden;
    }

    /* Soft curved white divider carving into the orange panel */
    .auth-curve {
        position: absolute;
        top: 0;
        left: -1px;
        width: 118px;
        height: 100%;
        z-index: 1;
        pointer-events: none;
    }

    /* Subtle geometric rings */
    .auth-brand-pane::before,
    .auth-brand-pane::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.16);
        pointer-events: none;
    }

    .auth-brand-pane::before {
        width: 420px;
        height: 420px;
        top: -120px;
        right: -130px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.10) 0%, rgba(255, 255, 255, 0) 70%);
    }

    .auth-brand-pane::after {
        width: 320px;
        height: 320px;
        bottom: -95px;
        right: 40px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.08) 0%, rgba(255, 255, 255, 0) 70%);
    }

    /* Floating emblem straddling the curved seam */
    .auth-curve-badge {
        position: absolute;
        top: 50%;
        left: 52px;
        transform: translateY(-50%);
        z-index: 3;
        width: 104px;
        height: 104px;
        border-radius: 50%;
        background: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        box-shadow: 0 18px 40px rgba(154, 42, 6, 0.20), 0 0 0 8px rgba(255, 255, 255, 0.24);
    }

    .auth-curve-badge img {
        width: 100%;
        height: auto;
        object-fit: contain;
        display: block;
    }

    .auth-brand-content {
        position: relative;
        z-index: 2;
        max-width: 290px;
        margin-left: 28px;
    }

    .auth-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        padding: 5px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.24);
        margin-bottom: 16px;
    }

    .auth-panel-title {
        font-size: 1.75rem;
        font-weight: 700;
        line-height: 1.22;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
    }

    .auth-panel-desc {
        font-size: 0.88rem;
        line-height: 1.55;
        color: rgba(255, 255, 255, 0.88);
        margin: 0 0 22px;
    }

    .auth-feature-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .auth-feature-list li {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.83rem;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.94);
    }

    .auth-feature-icon {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.18);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        flex-shrink: 0;
    }

    /* ── Responsive ── */
    @media (max-width: 1199.98px) {
        .auth-brand-pane {
            flex-basis: 40%;
            padding-left: 120px;
            padding-right: 28px;
        }
        .auth-curve-badge {
            width: 86px;
            height: 86px;
            left: 44px;
        }
        .auth-brand-content {
            margin-left: 22px;
        }
        .auth-panel-title {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 991.98px) {
        .auth-brand-pane {
            display: none;
        }
        .auth-form-pane {
            flex: 1 1 100%;
            padding: 28px 24px 20px;
            background: #FAF9F6;
        }
        .auth-card {
            background: #FFFFFF;
            padding: 32px 26px;
            border-radius: 18px;
            border: 1px solid #ECE9E4;
            box-shadow: 0 12px 32px rgba(26, 26, 26, 0.05);
        }
    }

    @media (max-width: 480px) {
        .auth-card {
            padding: 26px 20px;
        }
        .demo-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="auth-shell">

    {{-- Left: Clean Compact Login Form --}}
    <section class="auth-form-pane">
        <div class="auth-form-center">
            <div class="auth-card">

                <div class="auth-brand-wrap">
                    <a href="{{ route('home') }}" class="auth-brand-pill" title="Back to Home">
                        <img src="{{ $brandLogo ?? asset('images/logo.png') }}" alt="Skills Hut HRM Logo">
                    </a>
                </div>

                <h1 class="auth-title">Sign In</h1>
                <p class="auth-subtitle">Access your Skills Hut HRM workspace</p>

                @if (session('error'))
                    <div class="auth-alert auth-alert-danger" role="alert">
                        <i class="fa-solid fa-circle-exclamation mt-1"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if (session('success'))
                    <div class="auth-alert auth-alert-success" role="status">
                        <i class="fa-solid fa-circle-check mt-1"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST">
                    @csrf

                    <div class="field-group">
                        <label for="email" class="form-label">
                            <i class="fa-regular fa-envelope"></i>
                            <span>Email Address</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="name@company.com"
                            autocomplete="username"
                            required
                            autofocus
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label for="password" class="form-label">
                            <i class="fa-solid fa-lock"></i>
                            <span>Password</span>
                        </label>
                        <div class="password-wrap">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                            >
                            <button type="button" class="btn-toggle-pw" onclick="togglePassword()" aria-label="Toggle password visibility">
                                <i class="fa-regular fa-eye" id="toggle-icon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn-login">
                        <span>Sign In</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>

                <div class="demo-box" aria-label="Demo login credentials">
                    <div class="demo-box-header">
                        <span class="demo-box-title">Quick Demo Login</span>
                        <span class="demo-pass-chip">Pass: Demo@12345</span>
                    </div>
                    <div class="demo-grid">
                        <button type="button" class="demo-chip" data-demo-email="admin@example.com" onclick="fillDemoCredentials(this, 'admin@example.com')">
                            <span class="demo-chip-role">Super Admin</span>
                            <span class="demo-chip-email">admin@example.com</span>
                        </button>
                        <button type="button" class="demo-chip" data-demo-email="hr@example.com" onclick="fillDemoCredentials(this, 'hr@example.com')">
                            <span class="demo-chip-role">HR Admin</span>
                            <span class="demo-chip-email">hr@example.com</span>
                        </button>
                        <button type="button" class="demo-chip" data-demo-email="teamlead@example.com" onclick="fillDemoCredentials(this, 'teamlead@example.com')">
                            <span class="demo-chip-role">Team Lead</span>
                            <span class="demo-chip-email">teamlead@example.com</span>
                        </button>
                        <button type="button" class="demo-chip" data-demo-email="employee@example.com" onclick="fillDemoCredentials(this, 'employee@example.com')">
                            <span class="demo-chip-role">Employee</span>
                            <span class="demo-chip-email">employee@example.com</span>
                        </button>
                    </div>
                </div>

            </div>
        </div>

        <footer class="auth-footer">
            <span>&copy; {{ date('Y') }} Skills Hut Ltd &middot; HRM Portal</span>
        </footer>
    </section>

    {{-- Right: Curved Skills Hut Brand Panel --}}
    <aside class="auth-brand-pane" aria-hidden="true">
        <svg class="auth-curve" viewBox="0 0 120 900" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,0 L72,0 C128,220 128,680 72,900 L0,900 Z" fill="#FFFFFF" />
        </svg>

        <div class="auth-curve-badge">
            <img src="{{ $brandLogo ?? asset('images/logo.png') }}" alt="">
        </div>

        <div class="auth-brand-content">
            <span class="auth-eyebrow">
                <i class="fa-solid fa-layer-group"></i>
                People Operations
            </span>
            <h2 class="auth-panel-title">Built for smooth team workflows.</h2>
            <p class="auth-panel-desc">
                Manage employee directories, departments, and leave approvals from one role-based dashboard.
            </p>
            <ul class="auth-feature-list">
                <li>
                    <span class="auth-feature-icon"><i class="fa-solid fa-users"></i></span>
                    <span>Centralized Employee Directory</span>
                </li>
                <li>
                    <span class="auth-feature-icon"><i class="fa-solid fa-calendar-check"></i></span>
                    <span>Multi-step Leave Approvals</span>
                </li>
                <li>
                    <span class="auth-feature-icon"><i class="fa-solid fa-bell"></i></span>
                    <span>Instant Role Notifications</span>
                </li>
            </ul>
        </div>
    </aside>

</div>
@endsection

@push('scripts')
<script>
    function fillDemoCredentials(button, email) {
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        emailInput.value = email;
        passwordInput.value = 'Demo@12345';

        document.querySelectorAll('.demo-chip').forEach(function (chip) {
            chip.classList.remove('is-selected');
        });
        if (button) {
            button.classList.add('is-selected');
        }
    }

    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('toggle-icon');
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        icon.classList.toggle('fa-eye', !isHidden);
        icon.classList.toggle('fa-eye-slash', isHidden);
    }
</script>
@endpush
