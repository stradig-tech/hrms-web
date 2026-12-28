@php
    $hasPhoto = !empty($user->profile_picture) && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->profile_picture);
    $photoUrl = $hasPhoto ? asset('storage/' . $user->profile_picture) : null;
    $initials = strtoupper(substr(trim($user->name ?? 'U'), 0, 2));
@endphp

<div class="mb-4 pb-3 border-bottom" style="border-color:#F0EEEA !important;">
    <label class="form-label d-block">Profile Photo</label>
    <div class="d-flex align-items-center gap-3 flex-wrap">
        <div style="width:72px; height:72px; border-radius:16px; overflow:hidden; background:#FFF0EB; color:#FF5E2B; display:flex; align-items:center; justify-content:center; font-family:'Outfit',sans-serif; font-weight:700; font-size:1.35rem; border:2px solid #F3DCD3; flex-shrink:0;">
            @if ($photoUrl)
                <img src="{{ $photoUrl }}" alt="{{ $user->name }}" id="editPhotoPreview" style="width:100%; height:100%; object-fit:cover; display:block;">
            @else
                <span id="editPhotoInitials">{{ $initials }}</span>
                <img src="" alt="" id="editPhotoPreview" class="d-none" style="width:100%; height:100%; object-fit:cover;">
            @endif
        </div>

        <div class="flex-grow-1" style="min-width:220px;">
            <input type="file"
                   name="profile_picture"
                   id="editPhotoInput"
                   class="form-control"
                   accept="image/png,image/jpeg,image/webp">
            <div class="text-muted mt-1" style="font-size:0.75rem;">
                PNG, JPG, JPEG, or WEBP &middot; Max 2 MB
            </div>
            @error('profile_picture')
                <div class="text-danger">{{ $message }}</div>
            @enderror

            @if ($hasPhoto)
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="remove_photo" value="1" id="removePhotoCheck">
                    <label class="form-check-label text-danger" for="removePhotoCheck" style="font-size:0.8rem; font-weight:500;">
                        Remove current profile photo
                    </label>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const input = document.getElementById('editPhotoInput');
        const preview = document.getElementById('editPhotoPreview');
        const initials = document.getElementById('editPhotoInitials');
        const removeCheck = document.getElementById('removePhotoCheck');
        if (!input || !preview) return;
        input.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                    if (initials) initials.classList.add('d-none');
                    if (removeCheck) removeCheck.checked = false;
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    })();
</script>
@endpush
