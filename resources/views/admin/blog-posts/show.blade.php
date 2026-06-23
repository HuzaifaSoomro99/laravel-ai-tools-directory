@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold mb-0">Blog Post Details</h3>

        <a href="{{ route('blog-posts.index') }}" class="btn btn-secondary">
            Back
        </a>

    </div>

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <h4 class="fw-bold mb-3">{{ $blogPost->title }}</h4>

            <p class="text-muted">
                <strong>Slug:</strong> {{ $blogPost->slug }}
            </p>

            <p>
                <strong>Status:</strong>
                @if($blogPost->status)
                    <span class="badge bg-success">Published</span>
                @else
                    <span class="badge bg-secondary">Draft</span>
                @endif
            </p>

            @if($blogPost->featured_image)
                <img src="{{ asset('storage/'.$blogPost->featured_image) }}" class="img-fluid rounded mb-3" width="250">
            @endif

            <hr>

            <p class="text-muted">
                {{ $blogPost->excerpt }}
            </p>

            <hr>

            <div>
                {!! nl2br(e($blogPost->content)) !!}
            </div>

        </div>

    </div>

</div>

@endsection