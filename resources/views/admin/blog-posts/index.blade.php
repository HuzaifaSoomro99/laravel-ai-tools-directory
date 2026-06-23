@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold mb-0">Blog Posts</h3>

        <a href="{{ route('blog-posts.create') }}" class="btn btn-primary">
            + Add Blog Post
        </a>

    </div>

    <div class="card shadow-sm border-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Published</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($posts as $blogPost)
                        <tr>

                            <td>{{ $blogPost->id }}</td>

                            <td class="fw-semibold">{{ $blogPost->title }}</td>

                            <td class="text-muted">{{ $blogPost->slug }}</td>

                            <td>
                                @if($blogPost->status)
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </td>

                            <td class="text-muted">
                                {{ $blogPost->published_at }}
                            </td>

                            <td class="text-end">

                                <a href="{{ route('blog-posts.show', $blogPost->id) }}" class="btn btn-sm btn-outline-info">
                                    View
                                </a>

                                <a href="{{ route('blog-posts.edit', $blogPost->id) }}" class="btn btn-sm btn-outline-warning">
                                    Edit
                                </a>

                                <form action="{{ route('blog-posts.destroy', $blogPost->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        Delete
                                    </button>
                                </form>

                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection