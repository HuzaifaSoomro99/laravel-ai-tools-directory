@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold mb-0">Contact Message Details</h3>

        <a href="{{ route('contacts.index') }}" class="btn btn-secondary">
            Back
        </a>

    </div>

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <div class="mb-3">
                <strong>Name:</strong>
                <div class="text-muted">{{ $contact->name }}</div>
            </div>

            <div class="mb-3">
                <strong>Email:</strong>
                <div class="text-muted">{{ $contact->email }}</div>
            </div>

            <div class="mb-3">
                <strong>Subject:</strong>
                <div class="text-muted">{{ $contact->subject }}</div>
            </div>

            <hr>

            <div class="mb-2">
                <strong>Message:</strong>
            </div>

            <div class="p-3 bg-light rounded border text-muted">
                {{ $contact->message }}
            </div>

        </div>

    </div>

</div>

@endsection