<div class="card h-100 border-0 shadow-sm text-center">

    <div class="card-body d-flex flex-column justify-content-center">

        <h5 class="card-title fw-semibold mb-3">
            {{ $category->name }}
        </h5>

        <a href="/categories/{{ $category->slug }}" class="btn btn-outline-primary btn-sm mt-auto">
            View Category
        </a>

    </div>

</div>