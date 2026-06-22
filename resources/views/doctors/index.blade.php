@extends('doctors.layouts.app')

@section('title', 'All Doctors')
@section('page-title', 'All Doctors')
@section('page-subtitle', 'Manage doctor records')

@section('page-actions')
    <a href="{{ route('doctors.create') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-plus me-1"></i> Add Doctor
    </a>
@endsection

@section('content')

{{-- Desktop Table --}}
<div class="card doctor-table-wrap">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Body</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($doctors as $doctor)
                <tr>
                    <td class="text-muted">{{ $loop->iteration }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $doctor->image) }}"
                             alt="{{ $doctor->title }}"
                             width="48" height="48"
                             class="rounded-2"
                             style="object-fit:cover;">
                    </td>
                    <td class="fw-500">{{ $doctor->title }}</td>
                    <td class="text-muted">{{ Str::limit($doctor->body, 60) }}</td>
                    <td>
                        @if($doctor->status === 'active')
                            <span class="badge badge-active rounded-pill">Active</span>
                        @else
                            <span class="badge badge-inactive rounded-pill">Inactive</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('doctors.show', $doctor->id) }}"
                           class="btn btn-sm btn-action-view me-1">View</a>
                        <a href="{{ route('doctors.edit', $doctor->id) }}"
                           class="btn btn-sm btn-action-edit me-1">Edit</a>
                        <form method="POST"
                              action="{{ route('doctors.destroy', $doctor->id) }}"
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-action-delete"
                                    onclick="return confirm('Delete this doctor?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-inbox d-block fs-3 mb-2"></i>No doctors found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Mobile Cards --}}
<div class="doctor-card-grid">
    @forelse($doctors as $doctor)
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex gap-3 mb-2">
                <img src="{{ asset('storage/' . $doctor->image) }}"
                     alt="{{ $doctor->title }}"
                     width="56" height="56"
                     class="rounded-2 flex-shrink-0"
                     style="object-fit:cover;">
                <div>
                    <p class="mb-1 fw-semibold">{{ $doctor->title }}</p>
                    @if($doctor->status === 'active')
                        <span class="badge badge-active rounded-pill">Active</span>
                    @else
                        <span class="badge badge-inactive rounded-pill">Inactive</span>
                    @endif
                </div>
            </div>
            <p class="text-muted small mb-3">{{ Str::limit($doctor->body, 90) }}</p>
            <div class="d-flex gap-2">
                <a href="{{ route('doctors.show', $doctor->id) }}"
                   class="btn btn-sm btn-action-view flex-fill">View</a>
                <a href="{{ route('doctors.edit', $doctor->id) }}"
                   class="btn btn-sm btn-action-edit flex-fill">Edit</a>
                <form method="POST"
                      action="{{ route('doctors.destroy', $doctor->id) }}"
                      class="flex-fill">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-action-delete w-100"
                            onclick="return confirm('Delete this doctor?')">Delete</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="card">
        <div class="card-body text-center text-muted py-5">
            <i class="bi bi-inbox d-block fs-3 mb-2"></i>No doctors found.
        </div>
    </div>
    @endforelse
</div>

@endsection
