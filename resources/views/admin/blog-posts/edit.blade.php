@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Edit Blog Post</h3>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form action="{{ route('blog-posts.update', $blogPost->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-8">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ $blogPost->title }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-control" value="{{ $blogPost->slug }}">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Current Image</label><br>

                        @if($blogPost->featured_image)
                            <img src="{{ asset('storage/'.$blogPost->featured_image) }}" class="img-thumbnail mb-2" width="150">
                        @endif

                        <input type="file" name="featured_image" class="form-control">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Excerpt</label>
                        <textarea name="excerpt" class="form-control" rows="3">{{ $blogPost->excerpt }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Content</label>
                        <textarea name="content" class="form-control" rows="8">{{ $blogPost->content }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control" value="{{ $blogPost->meta_title }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" class="form-control">{{ $blogPost->meta_description }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ $blogPost->status ? 'selected' : '' }}>Published</option>
                            <option value="0" {{ !$blogPost->status ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Published At</label>
                        <input type="datetime-local"
                               name="published_at"
                               class="form-control"
                               value="{{ $blogPost->published_at ? \Carbon\Carbon::parse($blogPost->published_at)->format('Y-m-d\TH:i') : '' }}">
                    </div>

                    <div class="col-12 mt-3">
                        <button type="submit" class="btn btn-primary">
                            Update Blog Post
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>

</div>

@endsection