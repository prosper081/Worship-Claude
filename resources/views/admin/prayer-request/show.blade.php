@extends('admin.layout.app')

@section('content')
<div class="container">
    <h3>Prayer Request #{{ $req->id }}</h3>
    <p><strong>Name:</strong> {{ $req->name }}</p>
    <p><strong>Contact:</strong> {{ $req->contact }}</p>
    <p><strong>Request:</strong><br>{{ $req->prayer_request }}</p>
    <a href="{{ route('admin.prayer.request') }}" class="btn btn-secondary">Back</a>
</div>
@endsection
