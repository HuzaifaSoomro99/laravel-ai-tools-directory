<div class="card h-100 shadow-sm border-0">
    
    <div class="card-body d-flex flex-column">

        <h5 class="card-title fw-semibold">
            {{ $blog->title }}
        </h5>

        <p class="text-muted small mb-3">
            {{ Str::limit($blog->excerpt ?? '', 120) }}
        </p>

        <div class="mt-auto">
            <a href="/blog/{{ $blog->slug }}" class="btn btn-sm btn-primary">
                Read More
            </a>
        </div>

    </div>

</div>