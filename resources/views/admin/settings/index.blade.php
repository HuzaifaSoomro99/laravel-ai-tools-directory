@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold mb-0">Settings</h3>

        <a href="{{ route('settings.create') }}" class="btn btn-primary">
            + Add Setting
        </a>

    </div>

    <div class="card shadow-sm border-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Site Name</th>
                        <th>Logo</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($settings as $setting)
                        <tr>

                            <td>{{ $setting->id }}</td>

                            <td class="fw-semibold">{{ $setting->site_name }}</td>

                            <td>
                                @if($setting->logo)
                                    <img src="{{ asset('storage/'.$setting->logo) }}" width="40" class="rounded">
                                @endif
                            </td>

                            <td class="text-end">

                                <a href="{{ route('settings.show', $setting->id) }}" class="btn btn-sm btn-outline-info">
                                    View
                                </a>

                                <a href="{{ route('settings.edit', $setting->id) }}" class="btn btn-sm btn-outline-warning">
                                    Edit
                                </a>

                                <form action="{{ route('settings.destroy', $setting->id) }}" method="POST" class="d-inline">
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