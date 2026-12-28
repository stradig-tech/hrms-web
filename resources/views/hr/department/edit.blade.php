@extends('hr.layouts.hr')

@section('title', 'Edit Department - Skills Hut Ltd')

@push('styles')
<style>
    .page-title { font-family: 'Outfit', sans-serif; font-size: 1.6rem; font-weight: 700; color: #1A1A1A; }
    .page-subtitle { font-size: 0.85rem; color: #7F7F7F; }
    .form-card { background: #fff; border: 1px solid #E2E0DD; border-radius: 14px; padding: 28px; }
    .form-section-title { font-family: 'Outfit', sans-serif; font-size: 0.95rem; font-weight: 700; color: #1A1A1A; padding-bottom: 12px; border-bottom: 1px solid #F4F4F0; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
    .form-section-title i { color: #FF5E2B; }
    .form-label { font-size: 0.82rem; font-weight: 600; color: #4A4A4A; margin-bottom: 7px; }
    .form-control, .form-select { border: 1px solid #E2E0DD; border-radius: 8px; padding: 11px 14px; font-size: 0.88rem; color: #1A1A1A; }
    .form-control:focus, .form-select:focus { border-color: #FF5E2B; box-shadow: 0 0 0 3px rgba(255,94,43,0.1); outline: none; }
    .btn-save { background: #FF5E2B; color: #fff; border: none; border-radius: 8px; padding: 11px 28px; font-size: 0.9rem; font-weight: 600; }
    .btn-save:hover { background: #E04B1A; color: #fff; }
    .btn-cancel { background: #fff; color: #4A4A4A; border: 1px solid #E2E0DD; border-radius: 8px; padding: 11px 24px; font-size: 0.9rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
    .btn-cancel:hover { background: #FAF9F6; color: #1A1A1A; }
</style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="page-title mb-1">Edit Department</h1>
            <p class="page-subtitle mb-0">Update department name, description, or active status.</p>
        </div>
        <a href="{{ route('hr_admin.department.index') }}" class="btn-cancel">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('hr_admin.department.update', $department->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <div class="form-card">
                    <div class="form-section-title">
                        <i class="bi bi-diagram-3-fill"></i> Department Information
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Department Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $department->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $department->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-0">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="active" {{ old('status', $department->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $department->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-3 mt-4">
            <button type="submit" class="btn-save d-inline-flex align-items-center gap-2">
                <i class="bi bi-check-lg"></i> Update Department
            </button>
            <a href="{{ route('hr_admin.department.index') }}" class="btn-cancel">Cancel</a>
        </div>
    </form>
@endsection
