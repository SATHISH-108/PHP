@extends('doctors.layouts.app')

@section('title', $doctor->title)
@section('page-title', $doctor->title)
@section('page-subtitle', 'Doctor details')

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

                {{-- Image --}}
                <div class="text-center mb-4">
                    <img src="{{ asset('storage/' . $doctor->image) }}"
                         alt="{{ $doctor->title }}"
                         class="rounded-3"
                         style="width:120px; height:120px; object-fit:cover; border:1px solid #e5e7eb;">
                </div>

                {{-- Details --}}
                <table class="table table-borderless mb-0" style="font-size:.93rem;">
                    <tr>
                        <td class="text-muted ps-0" width="90">Title</td>
                        <td class="fw-semibold">{{ $doctor->title }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted ps-0">Body</td>
                        <td>{{ $doctor->body }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted ps-0">Status</td>
                        <td>
                            @if($doctor->status === 'active')
                                <span class="badge badge-active rounded-pill">Active</span>
                            @else
                                <span class="badge badge-inactive rounded-pill">Inactive</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted ps-0">Created</td>
                        <td>{{ $doctor->created_at->format('d M Y') }}</td>
                    </tr>
                </table>

                <hr class="my-3">

                <div class="d-flex gap-2">
                    <a href="{{ route('doctors.edit', $doctor->id) }}"
                       class="btn btn-sm btn-action-edit flex-fill">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <form method="POST"
                          action="{{ route('doctors.destroy', $doctor->id) }}"
                          class="flex-fill">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-action-delete w-100"
                                onclick="return confirm('Delete this doctor?')">
                            <i class="bi bi-trash me-1"></i>Delete
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
