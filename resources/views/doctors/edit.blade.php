@extends('doctors.layouts.app')

@section('title', 'Edit Doctor')
@section('page-title', 'Edit Doctor')
@section('page-subtitle', '{{ $doctor->title }}')

@section('page-actions')
    <a href="{{ route('doctors.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-7 col-lg-5">
        <div class="card">
            <div class="card-body p-4">
                <form method="POST"
                      action="{{ route('doctors.update', $doctor->id) }}"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $doctor->title) }}">
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Body <span class="text-danger">*</span></label>
                        <textarea name="body" rows="4"
                                  class="form-control @error('body') is-invalid @enderror">{{ old('body', $doctor->body) }}</textarea>
                        @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <img id="imagePreview"
                                 src="{{ asset('storage/' . $doctor->image) }}"
                                 alt="Current"
                                 class="rounded-2"
                                 style="width:64px; height:64px; object-fit:cover; border:1px solid #e5e7eb;">
                            <small class="text-muted">Leave blank to keep current image</small>
                        </div>
                        <input type="file" name="image" accept="image/*" id="imageInput"
                               class="form-control @error('image') is-invalid @enderror">
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="">Select status</option>
                            <option value="active"   {{ old('status', $doctor->status) == 'active'   ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $doctor->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-outline-dark">Update Doctor</button>
                        <a href="{{ route('doctors.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('imageInput').addEventListener('change', function () {
        if (this.files[0]) {
            document.getElementById('imagePreview').src = URL.createObjectURL(this.files[0]);
        }
    });
</script>
@endsection
