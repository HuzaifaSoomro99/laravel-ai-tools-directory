@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <h3 class="fw-bold mb-4">Create Setting</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form action="{{ route('settings.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Site Name</label>
                        <input type="text" name="site_name" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Logo</label>
                        <input type="file" name="logo" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Icon</label>
                        <input type="file" name="favicon" class="form-control">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Site Description</label>
                        <textarea name="site_description" rows="3" class="form-control"></textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Facebook</label>
                        <input type="text" name="facebook" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">LinkedIn</label>
                        <input type="text" name="linkedin" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Twitter</label>
                        <input type="text" name="twitter" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" class="form-control"></textarea>
                    </div>

                    <div class="col-12 mt-3">
                        <button type="submit" class="btn btn-primary">
                            Save Settings
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection