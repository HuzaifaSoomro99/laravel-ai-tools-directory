@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <h3 class="fw-bold mb-4">Create Tool</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form action="{{ route('tools.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Website URL</label>
                        <input type="text" name="website_url" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pricing Type</label>
                        <input type="text" name="pricing_type" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Logo</label>
                        <input type="file" name="logo" class="form-control">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Short Description</label>
                        <input type="text" name="short_description" class="form-control">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Long Description</label>
                        <textarea name="long_description" rows="5" class="form-control"></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" class="form-control"></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Featured</label>
                        <select name="featured" class="form-select">
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <div class="col-12 mt-3">
                        <button type="submit" class="btn btn-primary">
                            Save Tool
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection