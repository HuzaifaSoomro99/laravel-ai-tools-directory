@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-0">Dashboard</h3>
            <p class="text-muted mb-0">
                Welcome, {{ auth()->user()->name }}
            </p>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger btn-sm">
                Logout
            </button>
        </form>

    </div>

    <!-- STATS CARDS -->
    <div class="row g-3">

        <!-- Tools -->
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Tools</h6>
                    <h2 class="fw-bold">{{ $toolsCount ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <!-- Blogs -->
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Blog Posts</h6>
                    <h2 class="fw-bold">{{ $blogsCount ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <!-- Categories -->
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Categories</h6>
                    <h2 class="fw-bold">{{ $categoriesCount ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <!-- CTA Pending -->
        <div class="col-md-3 col-sm-6">
            <div class="card shadow-sm border-0 border-danger">
                <div class="card-body text-center">
                    <h6 class="text-danger">Pending CTA</h6>
                    <h2 class="fw-bold text-danger">
                        {{ $pendingCtaCount ?? 0 }}
                    </h2>
                </div>
            </div>
        </div>

    </div>

    <!-- QUICK INFO SECTION -->
    <div class="row mt-4">

        <div class="col-md-8">

            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <h5 class="fw-bold">System Overview</h5>

                    <p class="text-muted mb-0">
                        This is your AI Tools Directory admin panel. You can manage tools, categories,
                        blog posts, pages, and user submissions from here.
                    </p>

                </div>
            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <h5 class="fw-bold">Quick Actions</h5>

                    <a href="{{ route('tools.create') }}" class="btn btn-primary btn-sm w-100 mb-2">
                        + Add Tool
                    </a>

                    <a href="{{ route('categories.create') }}" class="btn btn-outline-primary btn-sm w-100 mb-2">
                        + Add Category
                    </a>

                    <a href="{{ route('blog-posts.create') }}" class="btn btn-outline-dark btn-sm w-100">
                        + Add Blog Post
                    </a>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection