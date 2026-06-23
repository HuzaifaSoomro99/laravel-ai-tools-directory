<footer class="bg-dark text-light mt-auto pt-5 pb-3">

    <div class="container">
        <div class="row g-4">

            <div class="col-md-6">
                <h5 class="mb-3">
                    {{ $settings->site_name ?? 'Website' }}
                </h5>
                <p class="text-secondary">
                    {{ $settings->site_description ?? '' }}
                </p>
            </div>

            <div class="col-md-3">
                <h6 class="mb-3">Quick Links</h6>
                <ul class="list-unstyled">
                    <li><a href="/privacy-policy" class="text-decoration-none text-light">Privacy Policy</a></li>
                    <li><a href="/terms-and-conditions" class="text-decoration-none text-light">Terms & Conditions</a></li>
                    <li><a href="/disclaimer" class="text-decoration-none text-light">Disclaimer</a></li>
                </ul>
            </div>

            <div class="col-md-3">
                <h6 class="mb-3">Follow Us</h6>

                <a href="{{ $settings->facebook ?? '#' }}" class="btn btn-outline-light btn-sm mb-2 w-100">
                    Facebook
                </a>

                <a href="{{ $settings->linkedin ?? '#' }}" class="btn btn-outline-light btn-sm mb-2 w-100">
                    LinkedIn
                </a>

                <a href="{{ $settings->twitter ?? '#' }}" class="btn btn-outline-light btn-sm w-100">
                    Twitter
                </a>
            </div>

        </div>

        <hr class="border-secondary my-4">

        <div class="text-center text-muted small">
            © {{ date('Y') }} {{ $settings->site_name ?? 'Website' }}. All rights reserved.
        </div>
    </div>

</footer>