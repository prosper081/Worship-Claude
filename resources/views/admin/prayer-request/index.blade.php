@extends('admin.layout.app')
<?php
use Illuminate\Support\Facades\DB;
$prayerRequests = DB::table('prayer_requests')  // use your actual table name
                    ->where('is_enabled', 1)
                    ->orderBy('created_at', 'desc')
                    ->get();
?>
{{-- page title --}}
@section('page_title', 'Prayer Requests')

@section('content')

<div class="container-fluid py-2">
    {{-- Top Action Header Block --}}
    <div class="mb-4 d-flex flex-wrap gap-2 justify-content-between align-items-start">
        <div>
            <h2 class="fs-4 fw-bold text-dark mb-1">Prayer Requests</h2>
            <p class="text-muted small mb-0">Manage, view, and organize all system prayer requests.</p>
        </div>
        <a href="{{ route('admin.prayer.request.create') }}" class="btn btn-sm btn-primary">
            <i class="fa-solid fa-plus"></i> Add Request
        </a>
    </div>

    {{-- System Flash Alert Messages --}}
    @if(session('success'))

    @endif

    {{-- Main Content Table Card Box --}}
    <div class="card border border-light shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white p-3 p-md-4 border-bottom d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <h5 class="fw-bold text-dark mb-0 fs-6">Request List</h5>
            <input type="text" class="form-control form-control-sm" style="max-width: 200px;" placeholder="Search requests...">
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th scope="col" class="px-3 py-3">ID</th>
                            <th scope="col" class="px-3 py-3">Name</th>
                            <th scope="col" class="px-3 py-3 d-none d-md-table-cell">Contact</th>
                            <th scope="col" class="px-3 py-3">Prayer Request</th>
                            <th scope="col" class="px-3 py-3 d-none d-sm-table-cell">Status</th>
                            <th scope="col" class="px-3 py-3 ">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $r)
                        <tr>
                            <td class="px-3 py-2 text-muted small">{{ $r->id }}</td>
                            <td class="px-3 py-2">
                                <div class="fw-medium small text-nowrap text-dark">{{ $r->name }}</div>
                            </td>
                            <td class="px-3 py-2 small text-muted d-none d-md-table-cell">
                                {{ $r->contact }}
                            </td>
                            <td class="px-3 py-2 small text-secondary">
                                {{ Str::limit($r->prayer_request, 800) }}
                            </td>
                            <td class="px-3 py-2 d-none d-sm-table-cell">
                                @if ($r->is_enabled ?? true)
                                    <span class="badge bg-success">Is Enabled</span>
                                @else
                                    <span class="badge bg-secondary">Is Disabled</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-end">
                                <div class="d-flex flex-nowrap gap-1 justify-content-end">
                                    <a href="{{ route('admin.prayer.request.show', $r->id) }}" class="btn btn-sm btn-info" title="View">
                                        <i class="fa-solid fa-eye"></i> View
                                    </a>
                                    <a href="{{ route('admin.prayer.request.edit', $r->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fa-solid fa-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.prayer.request.destroy', $r->id) }}" method="POST" class="d-inline-block m-0" onsubmit="return confirm('Are you sure you want to delete this prayer request?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            {{-- Adjust span to 6 to properly cover all structural columns --}}
                            <td colspan="6" class="text-center py-5 text-muted">No prayer requests found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Optional: Keeps pagination layout clean and ready if your controller handles length --}}
            @if(method_exists($requests, 'hasPages') && $requests->hasPages())
            <div class="p-3 p-md-4 border-top">
                {{ $requests->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

@endsection
