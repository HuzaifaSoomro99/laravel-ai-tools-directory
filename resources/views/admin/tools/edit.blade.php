@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <h3 class="fw-bold mb-4">Edit Tool</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form action="{{ route('tools.update', $tool->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $tool->name }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-control" value="{{ $tool->slug }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ $tool->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Website URL</label>
                        <input type="text" name="website_url" class="form-control" value="{{ $tool->website_url }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pricing Type</label>
                        <input type="text" name="pricing_type" class="form-control" value="{{ $tool->pricing_type }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Logo</label><br>

                        @if($tool->logo)
                            <img src="{{ asset('storage/'.$tool->logo) }}" width="80" class="mb-2 rounded">
                        @endif

                        <input type="file" name="logo" class="form-control">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Short Description</label>
                        <input type="text" name="short_description" class="form-control" value="{{ $tool->short_description }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Long Description</label>
                        <textarea name="long_description" rows="5" class="form-control">{{ $tool->long_description }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control" value="{{ $tool->meta_title }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" class="form-control">{{ $tool->meta_description }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Featured</label>
                        <select name="featured" class="form-select">
                            <option value="0" {{ !$tool->featured ? 'selected' : '' }}>No</option>
                            <option value="1" {{ $tool->featured ? 'selected' : '' }}>Yes</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ $tool->status ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ !$tool->status ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-12 mt-3">
                        <button type="submit" class="btn btn-primary">
                            Update Tool
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection