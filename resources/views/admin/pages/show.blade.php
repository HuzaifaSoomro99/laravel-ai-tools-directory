@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold mb-0">Page Details</h3>

        <a href="{{ route('pages.index') }}" class="btn btn-secondary">
            Back
        </a>

    </div>

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <h4 class="fw-bold mb-3">{{ $page->title }}</h4>

            <p class="text-muted">
                <strong>Slug:</strong> {{ $page->slug }}
            </p>

            <p>
                <strong>Status:</strong>

                @if($page->status)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-secondary">Inactive</span>
                @endif

            </p>

            <hr>

            <div class="mb-3">
                <strong>Content:</strong>
            </div>

            <div class="p-3 bg-light border rounded">
                {!! nl2br(e($page->content)) !!}
            </div>

            <hr>

            <p>
                <strong>Meta Title:</strong> {{ $page->meta_title }}
            </p>

            <p>
                <strong>Meta Description:</strong> {{ $page->meta_description }}
            </p>

        </div>

    </div>

</div>

@endsection