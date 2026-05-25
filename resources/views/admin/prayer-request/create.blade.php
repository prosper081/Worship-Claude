@extends('admin.layout.app')

@section('content')
<div class="container">
    <h3>Add Prayer Request</h3>
    <form action="{{ route('admin.prayer.request.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" class="form-control" />
        </div>
        <div class="mb-3">
            <label class="form-label">Contact</label>
            <input name="contact" class="form-control" />
        </div>
        <div class="mb-3">
            <label class="form-label">Prayer Request</label>
            <textarea name="prayer_request" class="form-control" required></textarea>
        </div>
        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
