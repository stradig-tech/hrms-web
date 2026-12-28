<style>
    .avatar-uploader-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }

    .avatar-circle-trigger {
        position: relative;
        width: 84px;
        height: 84px;
        border-radius: 18px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #FFF0EB;
        color: #FF5E2B;
        border: 2px solid #F3DCD3;
        overflow: visible;
        transition: border-color 0.18s ease, transform 0.18s ease;
        margin: 0;
    }

    .avatar-circle-trigger:hover {
        border-color: #FF5E2B;
        transform: translateY(-1px);
    }

    .avatar-circle-img {
        width: 100%;
        height: 100%;
        border-radius: 16px;
        object-fit: cover;
        display: block;
    }

    .avatar-circle-initials {
        font-family: 'Outfit', sans-serif;
        font-size: 1.7rem;
        font-weight: 700;
        line-height: 1;
        color: #FF5E2B;
        user-select: none;
    }

    .avatar-camera-badge {
        position: absolute;
        right: -6px;
        bottom: -6px;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #FF5E2B;
        color: #FFFFFF;
        border: 2px solid #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        box-shadow: 0 4px 10px rgba(255, 94, 43, 0.35);
    }

    .avatar-remove-btn {
        background: transparent;
        border: none;
        padding: 0;
        font-size: 0.72rem;
        font-weight: 600;
        color: #DC2626;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .avatar-remove-btn:hover {
        text-decoration: underline;
    }
</style>

@php
    $hasPhoto = !empty($user->profile_picture) && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->profile_picture);
    $photoUrl = $hasPhoto ? asset('storage/' . $user->profile_picture) : null;
    $initials = strtoupper(substr(trim($user->name ?? 'U'), 0, 2));
@endphp

<div class="avatar-uploader-wrap">
    <form action="{{ $uploadRoute }}" method="POST" enctype="multipart/form-data" class="avatar-upload-form">
        @csrf
        <label class="avatar-circle-trigger" title="Upload profile photo">
            @if ($photoUrl)
                <img src="{{ $photoUrl }}" alt="{{ $user->name }}" class="avatar-circle-img">
            @else
                <span class="avatar-circle-initials">{{ $initials }}</span>
            @endif
            <span class="avatar-camera-badge">
                <i class="bi bi-camera-fill"></i>
            </span>
            <input type="file"
                   name="profile_picture"
                   class="d-none"
                   accept="image/png,image/jpeg,image/webp"
                   onchange="if (this.files && this.files[0]) this.form.submit();">
        </label>
    </form>

    @if ($hasPhoto)
        <form action="{{ $removeRoute }}" method="POST" class="avatar-remove-form"
              onsubmit="return confirm('Remove your profile photo?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="avatar-remove-btn">
                <i class="bi bi-trash3"></i> Remove
            </button>
        </form>
    @endif
</div>
