@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold mb-0">Category Details</h3>

        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            Back
        </a>

    </div>

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <h4 class="fw-bold mb-3">{{ $category->name }}</h4>

            <p class="text-muted">
                <strong>Slug:</strong> {{ $category->slug }}
            </p>

            <p>
                <strong>Status:</strong>
                @if($category->status)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-secondary">Inactive</span>
                @endif
            </p>

            <p class="text-muted">
                {{ $category->description }}
            </p>

            @if($category->icon)
                <img src="{{ asset('storage/'.$category->icon) }}" class="img-thumbnail mt-3" width="120">
            @endif

        </div>

    </div>

</div>

@endsection