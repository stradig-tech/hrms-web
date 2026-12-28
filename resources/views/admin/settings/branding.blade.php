@extends('admin.layouts.admin')

@section('title', 'Brand Logo Settings - Skills Hut Ltd')

@push('styles')
<style>
    .branding-card {
        background: #FFFFFF;
        border: 1px solid #E2E0DD;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
    }

    .logo-stage {
        border: 1px solid #E6E2DC;
        border-radius: 12px;
        padding: 28px;
        min-height: 150px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #FFFFFF;
        background-image:
            linear-gradient(45deg, #F5F4F1 25%, transparent 25%),
            linear-gradient(-45deg, #F5F4F1 25%, transparent 25%),
            linear-gradient(45deg, transparent 75%, #F5F4F1 75%),
            linear-gradient(-45deg, transparent 75%, #F5F4F1 75%);
        background-size: 16px 16px;
        background-position: 0 0, 0 8px, 8px -8px, -8px 0;
    }

    .logo-stage img {
        max-height: 76px;
        max-width: 100%;
        width: auto;
        object-fit: contain;
        display: block;
    }

    .upload-dropzone {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border: 2px dashed #D8D3CC;
        border-radius: 12px;
        padding: 28px 20px;
        background: #FAF9F6;
        cursor: pointer;
        text-align: center;
        transition: border-color 0.18s ease, background 0.18s ease;
    }

    .upload-dropzone:hover,
    .upload-dropzone.is-dragging {
        border-color: #FF5E2B;
        background: #FFF6F2;
    }

    .upload-dropzone input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }

    .upload-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #FFF0EB;
        color: #FF5E2B;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-bottom: 4px;
    }

    .status-pill {
        font-size: 0.72rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
    }

    .status-custom {
        background: #ECFDF5;
        color: #047857;
    }

    .status-default {
        background: #F4F4F0;
        color: #6B6660;
    }

    .preview-strip {
        border: 1px solid #E6E2DC;
        border-radius: 12px;
        background: #FFFFFF;
        overflow: hidden;
    }

    .preview-strip-header {
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #7F7F7F;
        padding: 8px 14px;
        background: #FAF9F6;
        border-bottom: 1px solid #EFECE7;
    }

    .preview-sidebar-box {
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px 16px;
        background: #FFFFFF;
    }

    .preview-sidebar-box img {
        max-height: 42px;
        max-width: 170px;
        width: auto;
        object-fit: contain;
    }

    .preview-navbar-box {
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 18px;
        background: #FFFFFF;
    }

    .preview-navbar-box img {
        max-height: 34px;
        max-width: 150px;
        width: auto;
        object-fit: contain;
    }

    .preview-nav-dots {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .preview-nav-dots span {
        width: 28px;
        height: 6px;
        border-radius: 999px;
        background: #E8E5DF;
    }

    .preview-nav-cta {
        width: 56px !important;
        height: 22px !important;
        background: #FF5E2B !important;
    }
</style>
@endpush

@section('content')
    {{-- Page Header --}}
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="page-title mb-1">Brand Logo</h1>
            <p class="page-subtitle mb-0">Upload a custom logo to display across the landing page, login screen, and all role sidebars.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-custom d-inline-flex align-items-center gap-2 text-decoration-none">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success py-2 px-3 mb-4 rounded-3" style="font-size:0.88rem;">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger py-2 px-3 mb-4 rounded-3" style="font-size:0.88rem;">
            <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
        </div>
    @endif

    <div class="row g-4">
        {{-- Upload Form --}}
        <div class="col-lg-7">
            <div class="branding-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="fs-5 fw-bold mb-0" style="font-family:'Outfit', sans-serif;">Upload New Logo</h2>
                    <span class="status-pill {{ $hasCustomLogo ? 'status-custom' : 'status-default' }}">
                        {{ $hasCustomLogo ? 'Custom Logo Active' : 'Default Logo Active' }}
                    </span>
                </div>

                <form action="{{ route('admin.settings.logo.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <label class="upload-dropzone mb-3" id="logoDropzone">
                        <input type="file" name="logo" id="logoInput" accept="image/png,image/jpeg,image/webp" required>
                        <span class="upload-icon"><i class="bi bi-cloud-arrow-up"></i></span>
                        <span class="fw-semibold" style="font-size:0.92rem; color:#1A1A1A;">Click to choose a logo or drag and drop</span>
                        <span class="text-muted" style="font-size:0.8rem;">PNG, JPG, JPEG, or WEBP &middot; Max 2 MB &middot; Transparent PNG recommended</span>
                        <span id="selectedFileName" class="badge rounded-pill mt-1 d-none" style="background:#FFF0EB; color:#FF5E2B; font-weight:600;"></span>
                    </label>

                    @error('logo')
                        <div class="text-danger small mb-3">{{ $message }}</div>
                    @enderror

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <button type="submit" class="btn btn-brand px-4 py-2 d-inline-flex align-items-center gap-2">
                            <i class="bi bi-upload"></i> Save Logo
                        </button>

                        @if ($hasCustomLogo)
                            <button type="button" class="btn btn-outline-custom px-3 py-2 d-inline-flex align-items-center gap-2 text-danger"
                                    onclick="if (confirm('Reset the brand logo back to the default logo?')) document.getElementById('resetLogoForm').submit();">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset to Default
                            </button>
                        @endif
                    </div>
                </form>

                @if ($hasCustomLogo)
                    <form id="resetLogoForm" action="{{ route('admin.settings.logo.reset') }}" method="POST" class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif
            </div>
        </div>

        {{-- Live Preview --}}
        <div class="col-lg-5">
            <div class="branding-card h-100 d-flex flex-column gap-3">
                <h2 class="fs-5 fw-bold mb-0" style="font-family:'Outfit', sans-serif;">Live Preview</h2>

                <div class="logo-stage">
                    <img src="{{ $brandLogo }}" alt="Current Brand Logo" id="logoPreviewMain">
                </div>

                <div class="preview-strip">
                    <div class="preview-strip-header">Portal Sidebar Preview</div>
                    <div class="preview-sidebar-box">
                        <img src="{{ $brandLogo }}" alt="Sidebar Logo Preview" id="logoPreviewSidebar">
                    </div>
                </div>

                <div class="preview-strip">
                    <div class="preview-strip-header">Landing Page Navbar Preview</div>
                    <div class="preview-navbar-box">
                        <img src="{{ $brandLogo }}" alt="Navbar Logo Preview" id="logoPreviewNavbar">
                        <div class="preview-nav-dots">
                            <span></span>
                            <span></span>
                            <span class="preview-nav-cta"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const input = document.getElementById('logoInput');
        const dropzone = document.getElementById('logoDropzone');
        const fileName = document.getElementById('selectedFileName');
        const previews = [
            document.getElementById('logoPreviewMain'),
            document.getElementById('logoPreviewSidebar'),
            document.getElementById('logoPreviewNavbar'),
        ];

        function showPreview(file) {
            if (!file || !file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                previews.forEach(function (img) {
                    if (img) img.src = e.target.result;
                });
            };
            reader.readAsDataURL(file);
            fileName.textContent = file.name;
            fileName.classList.remove('d-none');
        }

        if (input) {
            input.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    showPreview(this.files[0]);
                }
            });
        }

        if (dropzone) {
            ['dragenter', 'dragover'].forEach(function (evt) {
                dropzone.addEventListener(evt, function () {
                    dropzone.classList.add('is-dragging');
                });
            });
            ['dragleave', 'drop'].forEach(function (evt) {
                dropzone.addEventListener(evt, function () {
                    dropzone.classList.remove('is-dragging');
                });
            });
        }
    })();
</script>
@endpush
