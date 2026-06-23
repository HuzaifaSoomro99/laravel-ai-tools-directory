@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold mb-0">Pages</h3>

        <a href="{{ route('pages.create') }}" class="btn btn-primary">
            + Add Page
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
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($pages as $page)
                        <tr>

                            <td>{{ $page->id }}</td>

                            <td class="fw-semibold">{{ $page->title }}</td>

                            <td class="text-muted">{{ $page->slug }}</td>

                            <td>
                                @if($page->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td class="text-end">

                                <a href="{{ route('pages.show', $page->id) }}" class="btn btn-sm btn-outline-info">
                                    View
                                </a>

                                <a href="{{ route('pages.edit', $page->id) }}" class="btn btn-sm btn-outline-warning">
                                    Edit
                                </a>

                                <form action="{{ route('pages.destroy', $page->id) }}" method="POST" class="d-inline">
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