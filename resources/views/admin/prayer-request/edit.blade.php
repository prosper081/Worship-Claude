@extends('admin.layout.app')

@section('content')
<div class="container">
    <h3>Edit Prayer Request</h3>
    <form action="{{ route('admin.prayer.request.update', $req->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" value="{{ $req->name }}" class="form-control" />
        </div>
        <div class="mb-3">
            <label class="form-label">Contact</label>
            <input name="contact" value="{{ $req->contact }}" class="form-control" />
        </div>
        <div class="mb-3">
            <label class="form-label">Prayer Request</label>
            <textarea name="prayer_request" class="form-control" required>{{ $req->prayer_request }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Enabled</label>
            <select name="is_enabled" class="form-control">
                <option value="1" {{ ($req->is_enabled ?? '1') == '1' ? 'selected' : '' }}>Enabled</option>
                <option value="0" {{ ($req->is_enabled ?? '1') == '0' ? 'selected' : '' }}>Disabled</option>
            </select>
        </div>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
