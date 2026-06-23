@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <h3 class="fw-bold mb-4">Create Page</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form action="{{ route('pages.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-control">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Content</label>
                        <textarea name="content" rows="8" class="form-control"></textarea>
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
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <div class="col-12 mt-3">
                        <button type="submit" class="btn btn-primary">
                            Save Page
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection