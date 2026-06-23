@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold mb-0">Menus</h3>

        <a href="{{ route('menus.create') }}" class="btn btn-primary">
            + Add Menu
        </a>

    </div>

    <div class="card shadow-sm border-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>URL</th>
                        <th>Status</th>
                        <th>Order</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($menus as $menu)
                        <tr>

                            <td>{{ $menu->id }}</td>

                            <td class="fw-semibold">{{ $menu->name }}</td>

                            <td class="text-muted">{{ $menu->url }}</td>

                            <td>
                                @if($menu->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td>{{ $menu->order }}</td>

                            <td class="text-end">

                                <a href="{{ route('menus.show', $menu->id) }}" class="btn btn-sm btn-outline-info">
                                    View
                                </a>

                                <a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-sm btn-outline-warning">
                                    Edit
                                </a>

                                <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" class="d-inline">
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