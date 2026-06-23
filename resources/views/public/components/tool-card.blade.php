<div class="card h-100 shadow-sm border-0">

    <div class="card-body d-flex flex-column">

        <h5 class="card-title fw-semibold">
            {{ $tool->name }}
        </h5>

        <p class="card-text text-muted small flex-grow-1">
            {{ Str::limit($tool->short_description, 120) }}
        </p>

        <div class="mt-3 d-flex gap-2">

            <a href="/tools/{{ $tool->slug }}" class="btn btn-primary btn-sm w-100">
                View Details
            </a>

        </div>

    </div>

</div>