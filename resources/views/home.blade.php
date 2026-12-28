<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skills Hut HRM — Modern Workforce &amp; Leave Management</title>
    <meta name="description" content="Manage employees, departments, team leads, and multi-step leave approvals in one role-based HR platform built for Skills Hut Ltd.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --brand: #FF5E2B;
            --brand-dark: #E04B1A;
            --brand-soft: #FFF1EC;
            --ink: #1A1A1A;
            --ink-soft: #4A4641;
            --muted: #6F6A64;
            --surface: #FAF9F6;
            --surface-alt: #F4F2EE;
            --border: #E6E2DC;
            --dark-bg: #151921;
            --dark-muted: #9BA3AF;
            --font-display: 'Outfit', sans-serif;
            --font-sans: 'Plus Jakarta Sans', sans-serif;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            font-family: var(--font-sans);
            color: var(--ink);
            background: #FFFFFF;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5 {
            font-family: var(--font-display);
            letter-spacing: -0.02em;
            color: var(--ink);
        }

        .text-brand { color: var(--brand) !important; }

        /* ── Navbar ── */
        .site-nav {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(230, 226, 220, 0.8);
            transition: box-shadow 0.2s ease;
        }
        .site-nav.scrolled {
            box-shadow: 0 6px 24px rgba(26, 26, 26, 0.05);
        }
        .nav-brand-img {
            height: 38px;
            width: auto;
            display: block;
            object-fit: contain;
        }
        .site-nav .nav-link {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--ink-soft);
            padding: 8px 14px !important;
            border-radius: 8px;
            transition: color 0.18s ease, background 0.18s ease;
        }
        .site-nav .nav-link:hover {
            color: var(--brand);
            background: var(--brand-soft);
        }

        /* ── Buttons ── */
        .btn-brand {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: var(--brand);
            color: #FFFFFF;
            border: 1px solid var(--brand);
            border-radius: 999px;
            padding: 10px 22px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 6px 18px rgba(255, 94, 43, 0.24);
            transition: transform 0.18s ease, background 0.18s ease, box-shadow 0.18s ease;
        }
        .btn-brand:hover {
            background: var(--brand-dark);
            border-color: var(--brand-dark);
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(255, 94, 43, 0.30);
        }
        .btn-brand-lg {
            padding: 13px 28px;
            font-size: 0.96rem;
        }
        .btn-outline-brand {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #FFFFFF;
            color: var(--ink);
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 10px 22px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: border-color 0.18s ease, color 0.18s ease, background 0.18s ease;
        }
        .btn-outline-brand:hover {
            border-color: var(--brand);
            color: var(--brand);
            background: #FFF9F6;
        }
        .btn-outline-brand-lg {
            padding: 13px 28px;
            font-size: 0.96rem;
        }

        /* ── Section Helpers ── */
        .section-pad {
            padding: 84px 0;
        }
        .section-surface {
            background: var(--surface);
            border-top: 1px solid #EFECE7;
            border-bottom: 1px solid #EFECE7;
        }
        .eyebrow-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 0.76rem;
            font-weight: 600;
            color: var(--brand);
            background: var(--brand-soft);
            border: 1px solid rgba(255, 94, 43, 0.22);
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 18px;
        }
        .section-title {
            font-size: clamp(1.75rem, 3vw, 2.5rem);
            font-weight: 700;
            line-height: 1.18;
            margin-bottom: 12px;
        }
        .section-subtitle {
            font-size: 1rem;
            color: var(--muted);
            max-width: 620px;
            line-height: 1.6;
        }

        /* ── Hero ── */
        .hero-section {
            padding: 64px 0 72px;
            background:
                radial-gradient(650px 320px at 50% 0%, rgba(255, 94, 43, 0.08) 0%, rgba(255, 94, 43, 0) 70%),
                linear-gradient(180deg, #FFFFFF 0%, #FAF9F6 100%);
            border-bottom: 1px solid #EFECE7;
        }
        .hero-title {
            font-size: clamp(2.1rem, 4.6vw, 3.55rem);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -0.03em;
            max-width: 780px;
            margin: 0 auto 18px;
        }
        .hero-subtitle {
            font-size: 1.04rem;
            line-height: 1.65;
            color: var(--muted);
            max-width: 610px;
            margin: 0 auto 28px;
        }
        .hero-badges {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-top: 26px;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--ink-soft);
            background: #FFFFFF;
            border: 1px solid var(--border);
            padding: 7px 14px;
            border-radius: 999px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        }
        .hero-badge i {
            color: var(--brand);
            font-size: 0.88rem;
        }

        /* ── Pure HTML/CSS Dashboard Showcase ── */
        .showcase-wrap {
            position: relative;
            max-width: 1040px;
            margin: 48px auto 0;
        }
        .browser-frame {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 24px 64px rgba(26, 26, 26, 0.08);
            overflow: hidden;
        }
        .browser-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 16px;
            background: #F6F5F2;
            border-bottom: 1px solid var(--border);
        }
        .browser-dots {
            display: flex;
            gap: 6px;
        }
        .browser-dots span {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #DCD8D1;
        }
        .browser-dots span:first-child { background: #FF8766; }
        .browser-dots span:nth-child(2) { background: #F7CE68; }
        .browser-dots span:last-child { background: #7FD19C; }
        .browser-url {
            font-size: 0.74rem;
            color: var(--muted);
            background: #FFFFFF;
            border: 1px solid #E5E2DC;
            border-radius: 6px;
            padding: 3px 12px;
            flex: 0 1 280px;
        }
        .mock-app {
            display: grid;
            grid-template-columns: 180px 1fr;
            min-height: 360px;
            background: #F4F4F0;
        }
        .mock-sidebar {
            background: #FFFFFF;
            border-right: 1px solid #EAE6E0;
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .mock-side-logo {
            padding: 4px 8px 14px;
            margin-bottom: 6px;
            border-bottom: 1px solid #EFECE7;
        }
        .mock-side-logo img {
            height: 28px;
            width: auto;
        }
        .mock-nav-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.76rem;
            font-weight: 500;
            color: #6B6660;
            padding: 7px 10px;
            border-radius: 8px;
        }
        .mock-nav-item.active {
            background: var(--brand);
            color: #FFFFFF;
            font-weight: 600;
        }
        .mock-main {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .mock-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .mock-heading {
            font-family: var(--font-display);
            font-size: 1.05rem;
            font-weight: 700;
            margin: 0;
        }
        .mock-sub {
            font-size: 0.72rem;
            color: var(--muted);
        }
        .mock-kpis {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }
        .mock-kpi {
            background: #FFFFFF;
            border: 1px solid #ECE8E2;
            border-radius: 12px;
            padding: 14px;
        }
        .mock-kpi-label {
            font-size: 0.63rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #8A847D;
            margin-bottom: 6px;
        }
        .mock-kpi-val {
            font-family: var(--font-display);
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--ink);
            line-height: 1;
        }
        .mock-kpi-val.accent { color: var(--brand); }
        .mock-grid-2 {
            display: grid;
            grid-template-columns: 1.45fr 1fr;
            gap: 12px;
            flex: 1;
        }
        .mock-panel {
            background: #FFFFFF;
            border: 1px solid #ECE8E2;
            border-radius: 12px;
            padding: 14px;
        }
        .mock-panel-title {
            font-family: var(--font-display);
            font-size: 0.82rem;
            font-weight: 700;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .mock-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 0;
            border-bottom: 1px solid #F3F1ED;
            font-size: 0.74rem;
        }
        .mock-row:last-child { border-bottom: none; padding-bottom: 0; }
        .mock-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--brand-soft);
            color: var(--brand);
            font-weight: 700;
            font-size: 0.66rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .mock-pill {
            font-size: 0.64rem;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 999px;
            white-space: nowrap;
        }
        .mock-pill-ok { background: #ECFDF5; color: #047857; }
        .mock-pill-wait { background: #FFF7ED; color: #C2410C; }
        .mock-pill-info { background: #EFF6FF; color: #1D4ED8; }
        .mock-btn-mini {
            font-size: 0.64rem;
            font-weight: 700;
            color: #FFFFFF;
            background: var(--brand);
            padding: 3px 9px;
            border-radius: 6px;
        }
        .mock-activity-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--brand);
            margin-top: 5px;
            flex-shrink: 0;
        }

        /* Floating cards around hero mockup */
        .float-card {
            position: absolute;
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 12px 14px;
            box-shadow: 0 16px 36px rgba(26, 26, 26, 0.10);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 3;
        }
        .float-card-left {
            left: -24px;
            bottom: 34px;
        }
        .float-card-right {
            right: -22px;
            top: 86px;
        }
        .float-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        /* ── Value Cards ── */
        .value-card {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px 24px;
            height: 100%;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .value-card:hover {
            transform: translateY(-3px);
            border-color: rgba(255, 94, 43, 0.35);
            box-shadow: 0 14px 32px rgba(26, 26, 26, 0.05);
        }
        .icon-tile {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: var(--brand-soft);
            color: var(--brand);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 16px;
        }

        /* ── Alternating Modules Section ── */
        .module-row {
            padding: 40px 0;
        }
        .module-accordion .accordion-item {
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--border);
        }
        .module-accordion .accordion-button {
            background: transparent;
            padding: 13px 0;
            font-family: var(--font-sans);
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--ink);
            box-shadow: none !important;
        }
        .module-accordion .accordion-button:not(.collapsed) {
            color: var(--brand);
        }
        .module-accordion .accordion-button::after {
            background-size: 0.8rem;
            width: 0.8rem;
            height: 0.8rem;
        }
        .module-accordion .accordion-body {
            padding: 0 0 14px;
            font-size: 0.86rem;
            color: var(--muted);
            line-height: 1.55;
        }
        .module-visual {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 26px;
            position: relative;
        }
        .module-card {
            background: #FFFFFF;
            border: 1px solid #EAE6E0;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 10px 28px rgba(26, 26, 26, 0.04);
        }
        .module-mini-stat {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #FFFFFF;
            border: 1px solid #EAE6E0;
            border-radius: 12px;
            padding: 12px 14px;
            margin-top: 12px;
        }
        .progress-slim {
            height: 6px;
            border-radius: 999px;
            background: #F1EEE9;
            overflow: hidden;
        }
        .progress-slim > span {
            display: block;
            height: 100%;
            border-radius: 999px;
            background: var(--brand);
        }

        /* ── Workflow Steps ── */
        .workflow-card {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px 20px;
            height: 100%;
            position: relative;
        }
        .step-num {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: var(--brand);
            color: #FFFFFF;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.92rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            box-shadow: 0 6px 14px rgba(255, 94, 43, 0.25);
        }
        .workflow-role-tag {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--brand);
            margin-bottom: 4px;
        }

        /* ── Role Cards ── */
        .role-card {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .role-card:hover {
            transform: translateY(-3px);
            border-color: rgba(255, 94, 43, 0.35);
            box-shadow: 0 14px 32px rgba(26, 26, 26, 0.05);
        }
        .role-list {
            list-style: none;
            padding: 0;
            margin: 12px 0 18px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: 0.85rem;
            color: var(--ink-soft);
        }
        .role-list li {
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }
        .role-list i {
            color: #059669;
            margin-top: 2px;
            flex-shrink: 0;
        }
        .role-link {
            margin-top: auto;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--brand);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .role-link:hover {
            color: var(--brand-dark);
            gap: 8px;
        }

        /* ── Readiness Band ── */
        .readiness-band {
            background: #F6F4F0;
            border: 1px solid #EAE6DF;
            border-radius: 24px;
            padding: 40px 28px;
        }
        .readiness-card {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px;
            text-align: center;
            height: 100%;
        }

        /* ── CTA Banner ── */
        .cta-banner {
            background: linear-gradient(125deg, #FF7847 0%, #FF5E2B 52%, #DE4412 100%);
            border-radius: 24px;
            padding: 44px 40px;
            color: #FFFFFF;
            position: relative;
            overflow: hidden;
        }
        .cta-banner::before {
            content: '';
            position: absolute;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            right: -90px;
            top: -120px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.16) 0%, rgba(255, 255, 255, 0) 70%);
            pointer-events: none;
        }
        .cta-banner h2 {
            color: #FFFFFF;
        }
        .btn-white {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #FFFFFF;
            color: var(--brand);
            border: none;
            border-radius: 999px;
            padding: 13px 26px;
            font-size: 0.94rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 10px 24px rgba(124, 30, 0, 0.18);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .btn-white:hover {
            color: var(--brand-dark);
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(124, 30, 0, 0.24);
        }

        /* ── FAQ ── */
        .faq-wrap {
            max-width: 780px;
            margin: 0 auto;
        }
        .faq-accordion .accordion-item {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 12px !important;
            margin-bottom: 10px;
            overflow: hidden;
        }
        .faq-accordion .accordion-button {
            font-family: var(--font-sans);
            font-size: 0.94rem;
            font-weight: 600;
            color: var(--ink);
            padding: 16px 20px;
            background: #FFFFFF;
            box-shadow: none !important;
        }
        .faq-accordion .accordion-button:not(.collapsed) {
            color: var(--brand);
            background: #FFF9F6;
        }
        .faq-accordion .accordion-body {
            padding: 0 20px 18px;
            font-size: 0.89rem;
            line-height: 1.6;
            color: var(--muted);
            background: #FFF9F6;
        }

        /* ── Footer ── */
        .site-footer {
            background: var(--dark-bg);
            color: #E5E7EB;
            padding: 60px 0 26px;
        }
        .footer-logo-pill {
            display: inline-flex;
            align-items: center;
            background: #FFFFFF;
            padding: 8px 16px;
            border-radius: 10px;
            margin-bottom: 14px;
        }
        .footer-logo-pill img {
            height: 30px;
            width: auto;
        }
        .site-footer h6 {
            font-family: var(--font-display);
            font-size: 0.86rem;
            font-weight: 700;
            color: #FFFFFF;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 14px;
        }
        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 9px;
        }
        .footer-links a {
            font-size: 0.86rem;
            color: var(--dark-muted);
            text-decoration: none;
            transition: color 0.18s ease;
        }
        .footer-links a:hover {
            color: #FFFFFF;
        }
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.09);
            margin-top: 40px;
            padding-top: 20px;
            font-size: 0.8rem;
            color: var(--dark-muted);
        }

        /* ── Responsive ── */
        @media (max-width: 991.98px) {
            .float-card { display: none; }
            .mock-app { grid-template-columns: 1fr; }
            .mock-sidebar { display: none; }
            .mock-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .mock-grid-2 { grid-template-columns: 1fr; }
            .section-pad { padding: 60px 0; }
            .cta-banner { padding: 34px 24px; }
        }
        @media (max-width: 575.98px) {
            .hero-section { padding: 44px 0 52px; }
            .hero-actions { flex-direction: column; width: 100%; }
            .hero-actions a { width: 100%; }
        }
    </style>
</head>
<body>

    @php
        $dashboardUrl = null;
        if (auth('web')->check()) {
            $dashboardUrl = route('admin.dashboard');
        } elseif (auth('Hr')->check()) {
            $dashboardUrl = route('hr_admin.dashboard');
        } elseif (auth('tl')->check()) {
            $dashboardUrl = route('team_lead.dashboard');
        } elseif (auth('employee')->check()) {
            $dashboardUrl = route('employee.dashboard');
        }
    @endphp

    {{-- ── Sticky Navbar ── --}}
    <nav class="navbar navbar-expand-lg site-nav" id="siteNav">
        <div class="container">
            <a class="navbar-brand py-1" href="{{ route('home') }}">
                <img src="{{ $brandLogo ?? asset('images/logo.png') }}" alt="Skills Hut HRM" class="nav-brand-img">
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list fs-3"></i>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item"><a class="nav-link" href="#features">Modules</a></li>
                    <li class="nav-item"><a class="nav-link" href="#workflow">Workflow</a></li>
                    <li class="nav-item"><a class="nav-link" href="#roles">Portals</a></li>
                    <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @if ($dashboardUrl)
                        <a href="{{ $dashboardUrl }}" class="btn-brand">
                            <i class="bi bi-grid-1x2-fill"></i>
                            <span>Go to Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('admin.login') }}" class="btn-brand">
                            <span>Open Portal</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    {{-- ── Hero Section ── --}}
    <header class="hero-section">
        <div class="container text-center">
            <span class="eyebrow-pill">
                <i class="bi bi-layers-fill"></i>
                Role-Based HR Platform
            </span>

            <h1 class="hero-title">
                Manage People &amp; Leave Workflows in <span class="text-brand">One Workspace</span>
            </h1>

            <p class="hero-subtitle">
                Skills Hut HRM brings employee records, department hierarchy, team lead recommendations, and final leave approvals together with clear visibility for every role.
            </p>

            <div class="d-flex justify-content-center align-items-center gap-3 hero-actions">
                <a href="{{ $dashboardUrl ?? route('admin.login') }}" class="btn-brand btn-brand-lg">
                    <span>{{ $dashboardUrl ? 'Open Your Dashboard' : 'Launch Sign In Portal' }}</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
                <a href="#workflow" class="btn-outline-brand btn-outline-brand-lg">
                    <i class="bi bi-diagram-3"></i>
                    <span>See Approval Flow</span>
                </a>
            </div>

            <div class="hero-badges">
                <span class="hero-badge"><i class="bi bi-shield-check"></i> 4 Isolated Role Portals</span>
                <span class="hero-badge"><i class="bi bi-calendar2-check"></i> Multi-Step Leave Review</span>
                <span class="hero-badge"><i class="bi bi-bell"></i> In-App Notifications</span>
                <span class="hero-badge"><i class="bi bi-file-earmark-spreadsheet"></i> Instant CSV Exports</span>
            </div>

            {{-- Pure HTML/CSS Product Showcase Mockup --}}
            <div class="showcase-wrap text-start">
                <div class="float-card float-card-left">
                    <span class="float-icon" style="background:#ECFDF5; color:#059669;">
                        <i class="bi bi-check2-circle"></i>
                    </span>
                    <div>
                        <div style="font-size:0.78rem; font-weight:700; color:#1A1A1A;">Leave Approved</div>
                        <div style="font-size:0.7rem; color:#6F6A64;">Balance updated automatically</div>
                    </div>
                </div>

                <div class="float-card float-card-right">
                    <span class="float-icon" style="background:#FFF1EC; color:#FF5E2B;">
                        <i class="bi bi-bell-fill"></i>
                    </span>
                    <div>
                        <div style="font-size:0.78rem; font-weight:700; color:#1A1A1A;">2 Requests Ready</div>
                        <div style="font-size:0.7rem; color:#6F6A64;">Recommended by Team Lead</div>
                    </div>
                </div>

                <div class="browser-frame">
                    <div class="browser-bar">
                        <div class="browser-dots"><span></span><span></span><span></span></div>
                        <div class="browser-url">skillshut-hrm.local / admin / dashboard</div>
                    </div>
                    <div class="mock-app">
                        <div class="mock-sidebar">
                            <div class="mock-side-logo">
                                <img src="{{ $brandLogo ?? asset('images/logo.png') }}" alt="">
                            </div>
                            <div class="mock-nav-item active"><i class="bi bi-grid-1x2-fill"></i> Dashboard</div>
                            <div class="mock-nav-item"><i class="bi bi-people-fill"></i> Directory</div>
                            <div class="mock-nav-item"><i class="bi bi-diagram-3-fill"></i> Departments</div>
                            <div class="mock-nav-item"><i class="bi bi-calendar-event-fill"></i> Leave Queue</div>
                            <div class="mock-nav-item"><i class="bi bi-clock-history"></i> History</div>
                        </div>
                        <div class="mock-main">
                            <div class="mock-topbar">
                                <div>
                                    <div class="mock-heading">Admin Overview</div>
                                    <div class="mock-sub">Live workforce &amp; leave summary</div>
                                </div>
                                <span class="mock-btn-mini"><i class="bi bi-arrow-clockwise me-1"></i>Refresh</span>
                            </div>

                            <div class="mock-kpis">
                                <div class="mock-kpi">
                                    <div class="mock-kpi-label">Workforce</div>
                                    <div class="mock-kpi-val">Active</div>
                                </div>
                                <div class="mock-kpi">
                                    <div class="mock-kpi-label">Departments</div>
                                    <div class="mock-kpi-val">Mapped</div>
                                </div>
                                <div class="mock-kpi">
                                    <div class="mock-kpi-label">Team Leads</div>
                                    <div class="mock-kpi-val">Assigned</div>
                                </div>
                                <div class="mock-kpi">
                                    <div class="mock-kpi-label">Approvals</div>
                                    <div class="mock-kpi-val accent">Queue</div>
                                </div>
                            </div>

                            <div class="mock-grid-2">
                                <div class="mock-panel">
                                    <div class="mock-panel-title">
                                        <span>Approval Queue</span>
                                        <span style="font-size:0.68rem; color:#FF5E2B; font-weight:600;">Sample View</span>
                                    </div>
                                    <div class="mock-row">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="mock-avatar">EN</span>
                                            <div>
                                                <div class="fw-semibold">Engineering Team</div>
                                                <div class="text-muted" style="font-size:0.66rem;">Annual Leave &middot; 3 Days</div>
                                            </div>
                                        </div>
                                        <span class="mock-pill mock-pill-ok">Recommended</span>
                                        <span class="mock-btn-mini">Review</span>
                                    </div>
                                    <div class="mock-row">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="mock-avatar" style="background:#EFF6FF; color:#1D4ED8;">PD</span>
                                            <div>
                                                <div class="fw-semibold">Product Design</div>
                                                <div class="text-muted" style="font-size:0.66rem;">Casual Leave &middot; 2 Days</div>
                                            </div>
                                        </div>
                                        <span class="mock-pill mock-pill-wait">HR Review</span>
                                        <span class="mock-btn-mini">Review</span>
                                    </div>
                                    <div class="mock-row">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="mock-avatar" style="background:#ECFDF5; color:#047857;">OP</span>
                                            <div>
                                                <div class="fw-semibold">Operations</div>
                                                <div class="text-muted" style="font-size:0.66rem;">Sick Leave &middot; Attachment</div>
                                            </div>
                                        </div>
                                        <span class="mock-pill mock-pill-info">Approved</span>
                                        <span style="font-size:0.66rem; color:#6F6A64;">Logged</span>
                                    </div>
                                </div>

                                <div class="mock-panel">
                                    <div class="mock-panel-title"><span>Activity Feed</span></div>
                                    <div class="mock-row align-items-start">
                                        <span class="mock-activity-dot"></span>
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold">Team Lead Recommendation</div>
                                            <div class="text-muted" style="font-size:0.66rem;">Forwarded to HR queue</div>
                                        </div>
                                    </div>
                                    <div class="mock-row align-items-start">
                                        <span class="mock-activity-dot" style="background:#059669;"></span>
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold">Balance Updated</div>
                                            <div class="text-muted" style="font-size:0.66rem;">Remaining days recalculated</div>
                                        </div>
                                    </div>
                                    <div class="mock-row align-items-start">
                                        <span class="mock-activity-dot" style="background:#2563EB;"></span>
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold">New Hire Activated</div>
                                            <div class="text-muted" style="font-size:0.66rem;">Portal access enabled</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- ── Three Key Outcomes ── --}}
    <section class="section-pad">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Why Teams Rely on <span class="text-brand">Skills Hut HRM</span></h2>
                <p class="section-subtitle mx-auto">Built around the day-to-day workflows of growing teams — focused, structured, and easy to navigate.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="value-card">
                        <span class="icon-tile"><i class="bi bi-shield-lock-fill"></i></span>
                        <h4 class="fs-5 fw-bold mb-2">Clear Role Separation</h4>
                        <p class="text-muted mb-0" style="font-size:0.9rem; line-height:1.6;">
                            Dedicated authentication guards keep Super Admin, HR, Team Lead, and Employee workspaces cleanly isolated.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="value-card">
                        <span class="icon-tile"><i class="bi bi-calendar-check-fill"></i></span>
                        <h4 class="fs-5 fw-bold mb-2">Transparent Leave Control</h4>
                        <p class="text-muted mb-0" style="font-size:0.9rem; line-height:1.6;">
                            Every request moves through clear recommendation, review, and final decision steps with accurate leave balance updates.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="value-card">
                        <span class="icon-tile"><i class="bi bi-file-earmark-arrow-down-fill"></i></span>
                        <h4 class="fs-5 fw-bold mb-2">Audit-Ready Records</h4>
                        <p class="text-muted mb-0" style="font-size:0.9rem; line-height:1.6;">
                            Keep searchable leave history, supporting attachments, in-app notifications, and one-click CSV exports ready anytime.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── Core Platform Modules (Alternating Layout) ── --}}
    <section class="section-pad section-surface" id="features">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="section-title">Core <span class="text-brand">HR Modules</span>, Cleanly Connected</h2>
                <p class="section-subtitle mx-auto">Every screen shares one consistent design system and keeps your team's data in sync.</p>
            </div>

            {{-- Module 1 --}}
            <div class="row align-items-center g-5 module-row">
                <div class="col-lg-6">
                    <span class="eyebrow-pill mb-2">Organization</span>
                    <h3 class="fs-2 fw-bold mb-3">People &amp; Department Management</h3>
                    <p class="text-muted mb-3" style="line-height:1.65;">
                        Keep your employee directory organized by department, assign Heads of Department and Team Leads, and activate new hires only after approval.
                    </p>
                    <div class="accordion module-accordion" id="modPeople">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#modPeople1" aria-expanded="true">
                                    Employee Directory &amp; Profiles
                                </button>
                            </h2>
                            <div id="modPeople1" class="accordion-collapse collapse show" data-bs-parent="#modPeople">
                                <div class="accordion-body">View designations, joining dates, status badges, and full profile details across departments from one table.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#modPeople2">
                                    Department &amp; Team Lead Assignment
                                </button>
                            </h2>
                            <div id="modPeople2" class="accordion-collapse collapse" data-bs-parent="#modPeople">
                                <div class="accordion-body">Structure teams with designated leaders so leave requests route automatically to the right reviewer.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#modPeople3">
                                    Approval-Gated Onboarding
                                </button>
                            </h2>
                            <div id="modPeople3" class="accordion-collapse collapse" data-bs-parent="#modPeople">
                                <div class="accordion-body">HR submits new employees as pending until Super Admin approves them to activate portal login.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="module-visual">
                        <div class="module-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold" style="font-family:var(--font-display);">Team Directory</span>
                                <span class="mock-pill mock-pill-ok">Structured</span>
                            </div>
                            <div class="mock-row">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="mock-avatar">EN</span>
                                    <div><div class="fw-semibold">Engineering</div><div class="text-muted" style="font-size:0.7rem;">Assigned Team Lead</div></div>
                                </div>
                                <span class="mock-pill mock-pill-info">Active</span>
                            </div>
                            <div class="mock-row">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="mock-avatar" style="background:#EFF6FF; color:#1D4ED8;">PD</span>
                                    <div><div class="fw-semibold">Product Design</div><div class="text-muted" style="font-size:0.7rem;">HOD Linked</div></div>
                                </div>
                                <span class="mock-pill mock-pill-info">Active</span>
                            </div>
                            <div class="mock-row">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="mock-avatar" style="background:#FFF7ED; color:#C2410C;">NH</span>
                                    <div><div class="fw-semibold">New Hire Profile</div><div class="text-muted" style="font-size:0.7rem;">Awaiting Admin Approval</div></div>
                                </div>
                                <span class="mock-pill mock-pill-wait">Pending</span>
                            </div>
                        </div>
                        <div class="module-mini-stat">
                            <span class="float-icon" style="background:var(--brand-soft); color:var(--brand);"><i class="bi bi-person-check-fill"></i></span>
                            <div>
                                <div class="fw-bold" style="font-size:0.84rem;">Pending accounts stay locked</div>
                                <div class="text-muted" style="font-size:0.75rem;">Login activates only after Super Admin approval.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Module 2 --}}
            <div class="row align-items-center g-5 module-row flex-lg-row-reverse">
                <div class="col-lg-6">
                    <span class="eyebrow-pill mb-2">Leave Operations</span>
                    <h3 class="fs-2 fw-bold mb-3">Leave Requests, Balances &amp; History</h3>
                    <p class="text-muted mb-3" style="line-height:1.65;">
                        Replace messy email threads with structured forms, clear policy rules, document attachments, and automatic balance tracking for every leave type.
                    </p>
                    <div class="accordion module-accordion" id="modLeave">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#modLeave1" aria-expanded="true">
                                    Configurable Leave Types &amp; Quotas
                                </button>
                            </h2>
                            <div id="modLeave1" class="accordion-collapse collapse show" data-bs-parent="#modLeave">
                                <div class="accordion-body">Define annual, casual, sick, or custom leave types from the Super Admin dashboard with automatic day counts.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#modLeave2">
                                    Validated Requests &amp; Attachments
                                </button>
                            </h2>
                            <div id="modLeave2" class="accordion-collapse collapse" data-bs-parent="#modLeave">
                                <div class="accordion-body">Enforce meaningful leave reasons (minimum 5 words) and attach medical notes or supporting documents cleanly.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#modLeave3">
                                    Safe Balance Deduction Logic
                                </button>
                            </h2>
                            <div id="modLeave3" class="accordion-collapse collapse" data-bs-parent="#modLeave">
                                <div class="accordion-body">Declined or rejected requests never deduct days. Balances update strictly upon final approval.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="module-visual">
                        <div class="module-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold" style="font-family:var(--font-display);">Leave Balances</span>
                                <span class="mock-pill mock-pill-ok">Live Quota</span>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1" style="font-size:0.8rem;">
                                    <span class="fw-semibold">Annual Leave</span>
                                    <span class="text-muted">Available</span>
                                </div>
                                <div class="progress-slim"><span style="width:78%;"></span></div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1" style="font-size:0.8rem;">
                                    <span class="fw-semibold">Casual Leave</span>
                                    <span class="text-muted">Available</span>
                                </div>
                                <div class="progress-slim"><span style="width:62%; background:#2563EB;"></span></div>
                            </div>
                            <div>
                                <div class="d-flex justify-content-between mb-1" style="font-size:0.8rem;">
                                    <span class="fw-semibold">Sick Leave</span>
                                    <span class="text-muted">Available</span>
                                </div>
                                <div class="progress-slim"><span style="width:88%; background:#059669;"></span></div>
                            </div>
                        </div>
                        <div class="module-mini-stat">
                            <span class="float-icon" style="background:#ECFDF5; color:#059669;"><i class="bi bi-paperclip"></i></span>
                            <div>
                                <div class="fw-bold" style="font-size:0.84rem;">Attachments stored securely</div>
                                <div class="text-muted" style="font-size:0.75rem;">Reviewers preview supporting files right in the request.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Module 3 --}}
            <div class="row align-items-center g-5 module-row">
                <div class="col-lg-6">
                    <span class="eyebrow-pill mb-2">Visibility</span>
                    <h3 class="fs-2 fw-bold mb-3">Notifications &amp; CSV Reporting</h3>
                    <p class="text-muted mb-3" style="line-height:1.65;">
                        Keep everyone informed at every status change without chasing updates, and download clean spreadsheet exports whenever HR or leadership needs them.
                    </p>
                    <div class="accordion module-accordion" id="modReport">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#modReport1" aria-expanded="true">
                                    Role-Scoped Notification Inbox
                                </button>
                            </h2>
                            <div id="modReport1" class="accordion-collapse collapse show" data-bs-parent="#modReport">
                                <div class="accordion-body">Unread badges, quick dropdown previews, and one-click mark-as-read actions keep each role focused.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#modReport2">
                                    One-Click CSV Exports
                                </button>
                            </h2>
                            <div id="modReport2" class="accordion-collapse collapse" data-bs-parent="#modReport">
                                <div class="accordion-body">Stream clean leave history CSV reports directly from Admin and HR portals for offline review or archiving.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="module-visual">
                        <div class="module-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold" style="font-family:var(--font-display);">Alerts &amp; Reports</span>
                                <span class="mock-pill mock-pill-info">Real-time</span>
                            </div>
                            <div class="mock-row">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="float-icon" style="width:32px; height:32px; background:#EFF6FF; color:#2563EB; font-size:0.85rem;"><i class="bi bi-send-fill"></i></span>
                                    <div><div class="fw-semibold">New Request Submitted</div><div class="text-muted" style="font-size:0.7rem;">Team Lead notified instantly</div></div>
                                </div>
                            </div>
                            <div class="mock-row">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="float-icon" style="width:32px; height:32px; background:#ECFDF5; color:#059669; font-size:0.85rem;"><i class="bi bi-check-lg"></i></span>
                                    <div><div class="fw-semibold">Final Decision Posted</div><div class="text-muted" style="font-size:0.7rem;">Employee sees status immediately</div></div>
                                </div>
                            </div>
                            <div class="mock-row">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="float-icon" style="width:32px; height:32px; background:#FFF1EC; color:#FF5E2B; font-size:0.85rem;"><i class="bi bi-filetype-csv"></i></span>
                                    <div><div class="fw-semibold">Leave History Export</div><div class="text-muted" style="font-size:0.7rem;">Ready for Admin &amp; HR download</div></div>
                                </div>
                                <span class="mock-btn-mini">CSV</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── 4-Step Approval Workflow ── --}}
    <section class="section-pad" id="workflow">
        <div class="container">
            <div class="text-center mb-5">
                <span class="eyebrow-pill">How It Works</span>
                <h2 class="section-title">A Clear <span class="text-brand">Four-Step</span> Leave Workflow</h2>
                <p class="section-subtitle mx-auto">Every request follows a predictable path from submission to final decision — zero ambiguity.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <div class="workflow-card">
                        <span class="step-num">1</span>
                        <div class="workflow-role-tag">Employee</div>
                        <h5 class="fw-bold mb-2">Submit Request</h5>
                        <p class="text-muted mb-0" style="font-size:0.87rem; line-height:1.58;">Choose leave type, dates, clear reason, and optional attachment directly from the employee portal.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="workflow-card">
                        <span class="step-num">2</span>
                        <div class="workflow-role-tag">Team Lead</div>
                        <h5 class="fw-bold mb-2">Recommend or Decline</h5>
                        <p class="text-muted mb-0" style="font-size:0.87rem; line-height:1.58;">Review team coverage and leave details, then submit a recommendation or decline with context.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="workflow-card">
                        <span class="step-num">3</span>
                        <div class="workflow-role-tag">HR Admin</div>
                        <h5 class="fw-bold mb-2">Verify &amp; Review</h5>
                        <p class="text-muted mb-0" style="font-size:0.87rem; line-height:1.58;">Confirm policy compliance, balances, and attachments before routing to final approval.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="workflow-card">
                        <span class="step-num">4</span>
                        <div class="workflow-role-tag">Super Admin</div>
                        <h5 class="fw-bold mb-2">Approve or Reject</h5>
                        <p class="text-muted mb-0" style="font-size:0.87rem; line-height:1.58;">Finalize the request with one click. Approved days deduct automatically and everyone is notified.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── 4 Role Portals ── --}}
    <section class="section-pad section-surface" id="roles">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Purpose-Built <span class="text-brand">Role Portals</span></h2>
                <p class="section-subtitle mx-auto">Each user logs in through one unified entry screen and lands directly in their own dedicated workspace.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-xl-3">
                    <div class="role-card">
                        <span class="icon-tile"><i class="bi bi-shield-fill-check"></i></span>
                        <h5 class="fw-bold mb-1">Super Admin</h5>
                        <p class="text-muted small mb-0">Full organization control</p>
                        <ul class="role-list">
                            <li><i class="bi bi-check-circle-fill"></i><span>Manage departments &amp; leave types</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span>Approve new hires &amp; TL requests</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span>Final leave approvals &amp; CSV exports</span></li>
                        </ul>
                        <a href="{{ route('admin.login') }}" class="role-link">Sign in as Admin <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="role-card">
                        <span class="icon-tile"><i class="bi bi-person-badge-fill"></i></span>
                        <h5 class="fw-bold mb-1">HR Admin</h5>
                        <p class="text-muted small mb-0">Day-to-day people ops</p>
                        <ul class="role-list">
                            <li><i class="bi bi-check-circle-fill"></i><span>Onboard pending employees</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span>Propose team lead assignments</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span>Review requests &amp; export history</span></li>
                        </ul>
                        <a href="{{ route('admin.login') }}" class="role-link">Sign in as HR <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="role-card">
                        <span class="icon-tile"><i class="bi bi-people-fill"></i></span>
                        <h5 class="fw-bold mb-1">Team Lead</h5>
                        <p class="text-muted small mb-0">Team-level coordination</p>
                        <ul class="role-list">
                            <li><i class="bi bi-check-circle-fill"></i><span>View assigned team roster</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span>Recommend or decline leaves</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span>Receive instant request alerts</span></li>
                        </ul>
                        <a href="{{ route('admin.login') }}" class="role-link">Sign in as Team Lead <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="role-card">
                        <span class="icon-tile"><i class="bi bi-person-workspace"></i></span>
                        <h5 class="fw-bold mb-1">Employee</h5>
                        <p class="text-muted small mb-0">Simple self-service</p>
                        <ul class="role-list">
                            <li><i class="bi bi-check-circle-fill"></i><span>Track live leave balances</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span>Submit requests with attachments</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span>Follow real-time approval status</span></li>
                        </ul>
                        <a href="{{ route('admin.login') }}" class="role-link">Sign in as Employee <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── Readiness Band ── --}}
    <section class="section-pad">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="section-title">Practical Setup &amp; <span class="text-brand">Future-Ready</span> Design</h2>
            </div>
            <div class="readiness-band">
                <div class="row g-4 justify-content-center">
                    <div class="col-md-5">
                        <div class="readiness-card">
                            <span class="icon-tile mx-auto"><i class="bi bi-database-fill-check"></i></span>
                            <h5 class="fw-bold mb-2">Fast Local or Server Setup</h5>
                            <p class="text-muted mb-3" style="font-size:0.88rem; line-height:1.6;">
                                Powered by Laravel 12 with clean migrations, repeatable demo seeding, and SQLite or MySQL compatibility.
                            </p>
                            <a href="{{ route('admin.login') }}" class="role-link justify-content-center">Explore Demo Access <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="readiness-card">
                            <span class="icon-tile mx-auto"><i class="bi bi-rocket-takeoff-fill"></i></span>
                            <h5 class="fw-bold mb-2">Built to Grow With You</h5>
                            <p class="text-muted mb-3" style="font-size:0.88rem; line-height:1.6;">
                                Clean modular architecture ready to expand into attendance, payroll, and recruitment modules over time.
                            </p>
                            <a href="#faq" class="role-link justify-content-center">Read Common Questions <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── CTA Banner ── --}}
    <section class="pb-5">
        <div class="container">
            <div class="cta-banner">
                <div class="row align-items-center g-4 position-relative" style="z-index:1;">
                    <div class="col-lg-8">
                        <h2 class="fs-2 fw-bold mb-2">Ready to see Skills Hut HRM in action?</h2>
                        <p class="mb-0" style="color:rgba(255,255,255,0.9); max-width:560px; font-size:0.95rem;">
                            Open the unified sign-in portal to explore the Super Admin, HR Admin, Team Lead, and Employee dashboards.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ $dashboardUrl ?? route('admin.login') }}" class="btn-white">
                            <span>{{ $dashboardUrl ? 'Open Dashboard' : 'Go to Sign In' }}</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── FAQ ── --}}
    <section class="section-pad" id="faq">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title"><span class="text-brand">Frequently</span> Asked Questions</h2>
                <p class="section-subtitle mx-auto">Quick answers about how Skills Hut HRM handles access, leave approvals, and reporting.</p>
            </div>

            <div class="faq-wrap">
                <div class="accordion faq-accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true">
                                How do different roles sign in?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">Everyone uses the same clean sign-in page. The system automatically routes Super Admin, HR Admin, Team Lead, and Employee accounts to their own isolated dashboard.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                When are leave days deducted from an employee's balance?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">Leave days are deducted only when a request receives final approval from Super Admin. Declined or rejected requests leave the employee's balance untouched.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Can employees upload supporting documents with leave requests?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">Yes. Employees can attach supporting files such as medical notes directly when submitting a request, and reviewers can inspect them during approval.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Can HR or Super Admin export leave history data?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">Yes. Both Super Admin and HR Admin portals include one-click CSV exports for leave history records so teams can easily archive or analyze reports.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Can a newly added employee log in right away?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">No. Employees onboarded by HR start in a pending state and can only sign in after a Super Admin approves and activates their account.</div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                Does the system work on mobile and desktop screens?
                            </button>
                        </h2>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">Yes. The landing page, sign-in portal, and all four role dashboards adapt cleanly across desktop, tablet, and mobile viewports with a collapsible sidebar menu.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── Dark Footer ── --}}
    <footer class="site-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="footer-logo-pill">
                        <img src="{{ $brandLogo ?? asset('images/logo.png') }}" alt="Skills Hut HRM">
                    </div>
                    <p style="font-size:0.86rem; color:var(--dark-muted); max-width:340px; line-height:1.6;">
                        A clean, role-based HR and leave management workspace built for Skills Hut Ltd teams.
                    </p>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <h6>Platform</h6>
                    <ul class="footer-links">
                        <li><a href="#features">Modules</a></li>
                        <li><a href="#workflow">Approval Flow</a></li>
                        <li><a href="#roles">Role Portals</a></li>
                        <li><a href="#faq">FAQ</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-4 col-lg-3">
                    <h6>Workspaces</h6>
                    <ul class="footer-links">
                        <li><a href="{{ route('admin.login') }}">Super Admin Portal</a></li>
                        <li><a href="{{ route('admin.login') }}">HR Admin Portal</a></li>
                        <li><a href="{{ route('admin.login') }}">Team Lead Portal</a></li>
                        <li><a href="{{ route('admin.login') }}">Employee Portal</a></li>
                    </ul>
                </div>

                <div class="col-md-4 col-lg-2">
                    <h6>Access</h6>
                    <ul class="footer-links">
                        <li><a href="{{ route('admin.login') }}">Sign In</a></li>
                        <li><a href="{{ route('admin.signup') }}">Register</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <span>&copy; {{ date('Y') }} Skills Hut Ltd. All rights reserved.</span>
                <span>Skills Hut HRM Portal</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const nav = document.getElementById('siteNav');
            if (!nav) return;
            window.addEventListener('scroll', function () {
                nav.classList.toggle('scrolled', window.scrollY > 12);
            }, { passive: true });
        })();
    </script>
</body>
</html>
